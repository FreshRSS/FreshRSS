#!/bin/sh

# Read a variable from a file (Docker/Kubernetes secret), only for Apache/mod_auth_openidc
file_env() {
	# shellcheck disable=SC3043 # 'local' is supported by dash, ash, and bash, which are the shells used to run this script
	local var file_var var_value file_value
	var="$1"
	case "$var" in
	'' | *[!_0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ]*)
		echo "❌ Invalid variable name: $var"
		exit 15
		;;
	esac
	file_var="${var}_FILE"
	eval "var_value=\${$var:-}"
	eval "file_value=\${$file_var:-}"
	if [ -n "$var_value" ] && [ -n "$file_value" ]; then
		echo "❌ Both $var and $file_var are set, please define only one of them!"
		exit 13
	fi
	if [ -n "$file_value" ]; then
		var_value=$(cat <"$file_value") || {
			echo "❌ Could not read secret file $file_value for $file_var!"
			exit 14
		}
		export "$var=$var_value"
		unset "$file_var"
	fi
}

for secret_var in OIDC_CLIENT_SECRET OIDC_CLIENT_ID OIDC_CLIENT_CRYPTO_KEY; do
	file_env "$secret_var"
done

if [ "$(id -u)" -eq 0 ]; then
	ln -snf "/usr/share/zoneinfo/$TZ" /etc/localtime
	echo "$TZ" >/etc/timezone

	find /etc/php*/ -type f -name php.ini -exec sed -i -E \
		-e "\\#^;?date.timezone#s#^.*#date.timezone = $TZ#" \
		-e "\\#^;?post_max_size#s#^.*#post_max_size = 32M#" \
		-e "\\#^;?session.upload_progress.enabled#s#^.*#session.upload_progress.enabled = Off#" \
		-e "\\#^;?upload_max_filesize#s#^.*#upload_max_filesize = 32M#" {} \;
else
	# TZ controls libc; PHP reads a writable runtime override instead of /etc.
	mkdir -p /run/freshrss/php || exit 1
	printf 'date.timezone = "%s"\npost_max_size = 32M\nupload_max_filesize = 32M\nsession.upload_progress.enabled = Off\n' \
		"$TZ" >/run/freshrss/php/zz-freshrss.ini || exit 1
fi

while read -r config_path _; do
	if [ -f "$config_path" ]; then
		APACHE_CONFIG="$config_path"
		break
	fi
done <<EOF
/etc/apache2/sites-available/FreshRSS.Apache.conf # Debian
/etc/apache2/conf.d/FreshRSS.Apache.conf          # Alpine
/etc/httpd/conf/conf.d/FreshRSS.Apache.conf       # Arch
EOF

if [ -z "$APACHE_CONFIG" ]; then
	echo '❌ Apache configuration file not found!'
	exit 11
fi

if [ "$ENABLE_ACCESS_LOG" = "0" ]; then
	sed -E -i '/^[ \t]*CustomLog[ \t]/s/^/#/' "$APACHE_CONFIG"
fi

if [ -n "$LISTEN" ]; then
	sed -r -i "\\#^Listen#s#^.*#Listen $LISTEN#" "$APACHE_CONFIG"
fi

if [ -n "$TRUSTED_PROXY" ]; then
	if [ "$TRUSTED_PROXY" = "0" ]; then
		# Disable RemoteIPHeader and RemoteIPInternalProxy
		sed -r -i "/^\s*RemoteIP.*$/s/^/#/" "$APACHE_CONFIG"
	else
		# Custom list for RemoteIPInternalProxy
		sed -r -i "\\#^\s*RemoteIPInternalProxy#s#^.*#\tRemoteIPInternalProxy $TRUSTED_PROXY#" "$APACHE_CONFIG"
	fi
fi

# Normalise to 0 or 1, also for the CMD of the Docker images.
# Refuse to start with an unknown value, instead of possibly running without the expected access control.
case "$(printf '%s' "$OIDC_ENABLED" | tr '[:upper:]' '[:lower:]')" in
'' | false | no | off) OIDC_ENABLED=0 ;;
true | yes | on) OIDC_ENABLED=1 ;;
*[!0-9]*)
	echo '❌ Invalid value of OIDC_ENABLED! Use 1 (or true, yes, on) to enable OpenID Connect, or 0 (or false, no, off) to disable it.'
	exit 13
	;;
*[!0]*) OIDC_ENABLED=1 ;; # Number other than zero
*) OIDC_ENABLED=0 ;;
esac
export OIDC_ENABLED

if [ "$OIDC_ENABLED" = 1 ]; then
	# Default values
	export OIDC_SESSION_INACTIVITY_TIMEOUT="${OIDC_SESSION_INACTIVITY_TIMEOUT:-300}"
	export OIDC_SESSION_MAX_DURATION="${OIDC_SESSION_MAX_DURATION:-27200}"
	export OIDC_SESSION_TYPE="${OIDC_SESSION_TYPE:-server-cache}"
	export OIDC_DEFAULT_URL="${OIDC_DEFAULT_URL:-/i/}"

	# Debian
	(which a2enmod >/dev/null && a2enmod -q auth_openidc) ||
		# Alpine
		({ [ -f /etc/apache2/conf.d/00-mod-auth-openidc.conf ] ||
			mv /etc/apache2/conf.d/mod-auth-openidc.conf.bak /etc/apache2/conf.d/00-mod-auth-openidc.conf; } && echo 'Enabling module auth_openidc.') ||
		# Misc.
		(echo '❌ Failed to enable auth_openidc module!' && exit 12)

	if [ -n "$OIDC_SCOPES" ]; then
		# Compatibility with : as separator instead of space
		OIDC_SCOPES=$(echo "$OIDC_SCOPES" | tr ':' ' ')
		export OIDC_SCOPES
	fi
fi

if [ -n "$CRON_MIN" ]; then
	if [ "$(id -u)" -eq 0 ]; then
		awk -v RS='\0' '!/^(FRESHRSS_INSTALL|FRESHRSS_USER|HOME|PATH|PWD|SHLVL|TERM|_)=/ {gsub("\047", "\047\\\047\047"); print "export \047" $0 "\047"}' /proc/self/environ >/var/www/FreshRSS/Docker/env.txt
		sed </etc/crontab.freshrss.default \
			-r "s#^[^ ]+ #$CRON_MIN #" | crontab -
	else
		sed -r "s#^[^ ]+ #$CRON_MIN #" /etc/crontab.freshrss.default >/run/freshrss/crontab || exit 1
		supercronic -test /run/freshrss/crontab || exit 1
	fi
else
	# Restore PHP native garbage collection, because without cron daemon,
	# the Debian cron job (/etc/cron.d/php) that purges PHP session files does not run.
	# Alpine and Arch already do the same.
	if [ "$(id -u)" -eq 0 ]; then
		find /etc/php*/ -type f -name php.ini -exec sed -i -E \
			-e 's#^;?[[:space:]]*session\.gc_probability[[:space:]]*=.*#session.gc_probability = 1#' {} \;
	else
		# Rootless: use the runtime PHP override instead of /etc
		echo 'session.gc_probability = 1' >>/run/freshrss/php/zz-freshrss.ini || exit 1
	fi
fi

./cli/access-permissions.sh --only-userdirs || { [ "$(id -u)" -eq 0 ] || exit 1; }

php -f ./cli/prepare.php >/dev/null || { [ "$(id -u)" -eq 0 ] || exit 1; }

if [ -n "$FRESHRSS_INSTALL" ]; then
	# shellcheck disable=SC2046
	php -f ./cli/do-install.php -- \
		$(eval "echo \"$FRESHRSS_INSTALL\"" | sed -r 's/[\r\n]+/\n/g' | paste -s -)
	EXITCODE=$?

	if [ $EXITCODE -eq 3 ]; then
		echo 'ℹ️ FreshRSS already installed; no change performed.'
	elif [ $EXITCODE -eq 0 ]; then
		echo '✅ FreshRSS successfully installed.'
	else
		echo '❌ FreshRSS error during installation!'
		exit $EXITCODE
	fi
fi

if [ -n "$FRESHRSS_USER" ]; then
	# shellcheck disable=SC2046
	php -f ./cli/create-user.php -- \
		$(eval "echo \"$FRESHRSS_USER\"" | sed -r 's/[\r\n]+/\n/g' | paste -s -)
	EXITCODE=$?

	if [ $EXITCODE -eq 3 ]; then
		echo 'ℹ️ FreshRSS user already exists; no change performed.'
	elif [ $EXITCODE -eq 0 ]; then
		echo '✅ FreshRSS user successfully created.'
		./cli/list-users.php | xargs -n1 ./cli/actualize-user.php --user
	else
		echo '❌ FreshRSS error during the creation of a user!'
		exit $EXITCODE
	fi
fi

# Fix permissions of data added by prepare.php as well as a potential
# installation/user setup
./cli/access-permissions.sh --only-userdirs || { [ "$(id -u)" -eq 0 ] || exit 1; }

exec "$@"
