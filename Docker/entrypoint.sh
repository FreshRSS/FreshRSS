#!/bin/sh

# Read a variable from a file (Docker/Kubernetes secret).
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

for secret_var in OIDC_CLIENT_SECRET OIDC_CLIENT_ID; do
	file_env "$secret_var"
done

case "$(printf '%s' "$OIDC_ENABLED" | tr '[:upper:]' '[:lower:]')" in
'' | 0 | false | no | off) OIDC_ENABLED= ;;
*)
	echo 'ℹ️ OIDC_ENABLED is no longer used. OpenID Connect is now native to FreshRSS and is enabled by setting auth_type to oidc.'
	echo "   Configure the \`oidc\` array of ./data/config.php (or the OIDC_* environment variables), then remove OIDC_ENABLED."
	echo '   If the provider is on a local network, also add its host and port to INTERNAL_HOST_ALLOWLIST, e.g. id.example.net:443'
	echo '   See https://freshrss.github.io/FreshRSS/en/admins/16_OpenID-Connect.html'
	;;
esac

ln -snf "/usr/share/zoneinfo/$TZ" /etc/localtime
echo "$TZ" >/etc/timezone

find /etc/php*/ -type f -name php.ini -exec sed -i -E \
	-e "\\#^;?date.timezone#s#^.*#date.timezone = $TZ#" \
	-e "\\#^;?post_max_size#s#^.*#post_max_size = 32M#" \
	-e "\\#^;?session.upload_progress.enabled#s#^.*#session.upload_progress.enabled = Off#" \
	-e "\\#^;?upload_max_filesize#s#^.*#upload_max_filesize = 32M#" {} \;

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

if [ -n "$CRON_MIN" ]; then
	awk -v RS='\0' '!/^(FRESHRSS_INSTALL|FRESHRSS_USER|HOME|PATH|PWD|SHLVL|TERM|_)=/ {gsub("\047", "\047\\\047\047"); print "export \047" $0 "\047"}' /proc/self/environ >/var/www/FreshRSS/Docker/env.txt
	sed </etc/crontab.freshrss.default \
		-r "s#^[^ ]+ #$CRON_MIN #" | crontab -
else
	# Restore PHP native garbage collection, because without cron daemon,
	# the Debian cron job (/etc/cron.d/php) that purges PHP session files does not run.
	# Alpine and Arch already do the same.
	find /etc/php*/ -type f -name php.ini -exec sed -i -E \
		-e 's#^;?[[:space:]]*session\.gc_probability[[:space:]]*=.*#session.gc_probability = 1#' {} \;
fi

./cli/access-permissions.sh --only-userdirs

php -f ./cli/prepare.php >/dev/null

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

# Without mod_auth_openidc, http_auth would trust the Remote-User header of any TRUSTED_PROXY, and none would be open to everyone
if [ -n "$OIDC_ENABLED" ]; then
	auth_type=$(php -r 'require "./constants.php"; echo (@include DATA_PATH . "/config.php")["auth_type"] ?? "";')
	case "$auth_type" in
	http_auth | none)
		echo "⚠️ OIDC_ENABLED is set: switching auth_type from $auth_type to oidc."
		php -f ./cli/reconfigure.php -- --auth-type oidc || {
			echo '❌ Could not save auth_type: set it to oidc in ./data/config.php'
			exit 16
		}
		;;
	esac
fi

# Fix permissions of data added by prepare.php as well as a potential
# installation/user setup
./cli/access-permissions.sh --only-userdirs

exec "$@"
