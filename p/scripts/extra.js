// @license magnet:?xt=urn:btih:0b31508aeb0634b347b8270c7bee4d411b5d4109&dn=agpl-3.0.txt AGPL-3.0
'use strict';
/* globals closeNotification, context, fetch_reauth_status, notifs_html5_is_supported, openNotification, reauth_applies,
	reauth_link_of_click, update_reauth_window */

function forgetOpenCategories() {
	localStorage.removeItem('FreshRSS_open_categories');
}

function init_display(parent) {
	const theme = parent.querySelector('select#theme');
	if (!theme) {
		return;
	}
	theme.addEventListener('change', (e) => {
		const picked = parent.querySelector('.preview-container.picked');
		picked.classList.remove('picked');
		parent.querySelector(`[data-theme-preview="${e.target.value}"]`).classList.add('picked');
	});
}

// <password forms>
function togglePW(btn) {
	if (btn.classList.contains('active')) {
		hidePW(btn);
	} else {
		showPW(btn);
	}
	return false;
}

function showPW(btn) {
	const passwordField = btn.previousElementSibling;
	passwordField.setAttribute('type', 'text');
	btn.classList.add('active');
	clearTimeout(btn.timeoutHide);
	btn.timeoutHide = setTimeout(function () { hidePW(btn); }, 5000);
	return false;
}

function hidePW(btn) {
	clearTimeout(btn.timeoutHide);
	const passwordField = btn.previousElementSibling;
	passwordField.setAttribute('type', 'password');
	passwordField.nextElementSibling.classList.remove('active');
	return false;
}

function init_password_observers(parent) {
	parent.querySelectorAll('.toggle-password').forEach(function (btn) {
		btn.onclick = () => togglePW(btn);
	});
}

function init_password_byte_length_validation(parent) {
	parent.querySelectorAll('input[type="password"][data-max-bytes]').forEach(input => {
		function validate() {
			// Display custom validation error for the password input or unset any custom errors.
			if (new TextEncoder().encode(input.value).length > +input.dataset.maxBytes) {
				input.setCustomValidity(context.i18n.provided_password_too_long);
			} else {
				input.setCustomValidity('');
			}

			if (input.validity.customError) {
				// Update the displayed validation status immediately before
				// the user attempts to submit the form.
				input.reportValidity();
			}
		}

		input.addEventListener('input', validate);
		validate();
	});
}
// </password forms>

function init_archiving(parent) {
	parent.addEventListener('change', function (e) {
		if (e.target.id === 'use_default_purge_options') {
			parent.querySelectorAll('.archiving').forEach(function (element) {
				element.hidden = e.target.checked;
				if (!e.target.checked) element.style.visibility = 'visible'; 	// Help for Edge 44
			});
		}
	});
	parent.addEventListener('click', function (e) {
		if (e.target.closest('button[type=reset]')) {
			const archiving = document.getElementById('use_default_purge_options');
			if (archiving) {
				parent.querySelectorAll('.archiving').forEach(function (element) {
					element.hidden = archiving.getAttribute('data-leave-validation') == 1;
				});
			}
		}
	});
}

function init_update_feed() {
	const feed_update = document.querySelector('div.post#feed_update');
	if (!feed_update) {
		return;
	}

	const faviconUpload = feed_update.querySelector('#favicon-upload');
	const resetFavicon = feed_update.querySelector('#reset-favicon');
	const faviconError = feed_update.querySelector('#favicon-error');
	const faviconExt = feed_update.querySelector('#favicon-ext');
	const extension = faviconExt.querySelector('b');
	const faviconExtBtn = feed_update.querySelector('#favicon-ext-btn');
	const favicon = feed_update.querySelector('.favicon');

	function clearUploadedIcon() {
		faviconUpload.value = '';
	}
	function discardIconChange() {
		const resetField = feed_update.querySelector('input[name="resetFavicon"]');
		if (resetField) {
			resetField.remove();
		}
		const extBtn = feed_update.querySelector('input#extBtn');
		if (extBtn) {
			extBtn.remove();
		}
		if (faviconExtBtn) {
			faviconExtBtn.disabled = false;
			extension.innerText = extension.dataset.initialExt ?? extension.innerText;
		}
		if (extension.innerText == '') {
			faviconExt.classList.add('hidden');
		}
		clearUploadedIcon();
		favicon.src = favicon.dataset.initialSrc;

		const isCustomFavicon = favicon.getAttribute('src') !== favicon.dataset.originalIcon;
		resetFavicon.disabled = !isCustomFavicon;
	}

	faviconUpload.onchange = function () {
		if (faviconUpload.files.length === 0) {
			return;
		}

		faviconExt.classList.add('hidden');
		if (faviconUpload.files[0].size > context.max_favicon_upload_size) {
			faviconError.innerHTML = context.i18n.favicon_size_exceeded;
			discardIconChange();
			return;
		}
		if (faviconExtBtn) {
			faviconExtBtn.disabled = false;
			extension.innerText = extension.dataset.initialExt ?? extension.innerText;
		}
		faviconError.innerHTML = '';

		const resetField = feed_update.querySelector('input[name="resetFavicon"]');
		if (resetField) {
			resetField.remove();
		}
		const extBtn = feed_update.querySelector('input#extBtn');
		if (extBtn) {
			extBtn.remove();
		}
		resetFavicon.disabled = false;
		favicon.src = URL.createObjectURL(faviconUpload.files[0]);
	};

	resetFavicon.onclick = function (e) {
		e.preventDefault();
		if (resetFavicon.disabled) {
			return;
		}
		if (faviconExtBtn) {
			faviconExtBtn.disabled = false;
			extension.innerText = extension.dataset.initialExt ?? extension.innerText;
		}

		faviconExt.classList.add('hidden');
		faviconError.innerHTML = '';
		clearUploadedIcon();
		resetFavicon.insertAdjacentHTML('afterend', '<input type="hidden" name="resetFavicon" value="1" data-leave-validation="" />');
		resetFavicon.disabled = true;

		favicon.src = favicon.dataset.originalIcon;
	};

	feed_update.querySelector('form').addEventListener('reset', () => {
		faviconExt.classList.remove('hidden');
		faviconError.innerHTML = '';
		discardIconChange();
	});

	if (faviconExtBtn) {
		faviconExtBtn.onclick = async function (e) {
			e.preventDefault();
			faviconExtBtn.disabled = true;
			try {
				const resp = await fetch(faviconExtBtn.dataset.extensionUrl, {
					method: 'POST',
					headers: {
						'Accept': 'application/json',
						'Content-Type': 'application/json; charset=UTF-8',
					},
					body: JSON.stringify({
						'_csrf': context.csrf,
						'extAction': 'query_icon_info',
						'id': +feed_update.dataset.feedId
					}),
				});
				if (!resp.ok) {
					faviconExtBtn.disabled = false;
					throw new Error(`Custom favicons HTTP error ${resp.status}: ${resp.statusText}`);
				}
				const json = await resp.json();
				clearUploadedIcon();
				const resetField = feed_update.querySelector('input[name="resetFavicon"]');
				if (resetField) {
					resetField.remove();
				}
				faviconExtBtn.insertAdjacentHTML('afterend', '<input type="hidden" id="extBtn" value="1" data-leave-validation="" />');
				resetFavicon.disabled = false;
				faviconError.innerHTML = '';
				faviconExt.classList.remove('hidden');
				extension.dataset.initialExt = extension.innerText;
				extension.innerText = json.extName;
				favicon.src = json.iconUrl;
			} catch (error) {
				faviconExtBtn.disabled = false;
			}
		};
		faviconExtBtn.form.onsubmit = async function (e) {
			const extChanged = faviconExtBtn.disabled;
			const isSubmit = !e.submitter.hasAttribute('formaction');

			if (extChanged && isSubmit) {
				e.preventDefault();
				faviconExtBtn.form.querySelectorAll('[type="submit"]').forEach(el => {
					el.disabled = true;
				});
				await fetch(faviconExtBtn.dataset.extensionUrl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json; charset=utf-8'
					},
					body: JSON.stringify({
						'_csrf': context.csrf,
						'extAction': 'update_icon',
						'id': +feed_update.dataset.feedId
					}),
				});
				faviconExtBtn.form.onsubmit = null;
				faviconExtBtn.form.submit();
			}
		};
	}
}

// <slider>
const freshrssSliderLoadEvent = new Event('freshrss:slider-load');

function open_slider_listener(ev) {
	if (ev.ctrlKey || ev.shiftKey) {
		return;
	}
	const a = ev.target.closest('.open-slider');
	if (a) {
		if (!context.ajax_loading) {
			context.ajax_loading = true;
			const slider = document.getElementById('slider');
			const slider_content = document.getElementById('slider-content');
			const req = new XMLHttpRequest();
			slider_content.innerHTML = '';
			slider.classList.add('sliding');
			const ahref = a.href + '&ajax=1#slider';
			req.open('GET', ahref, true);
			req.responseType = 'document';
			req.onload = async function (e) {
				if (this.status === 403) {
					slider.classList.remove('sliding');
					context.ajax_loading = false;
					// Reauthentication dialog, then open the slider again; otherwise the reauthentication page (or fail if session expired)
					if (!await open_reauth_dialog(a.href, () => a.click())) {
						location.href = a.href;
					} else if (location.hash === '#slider') {
						location.hash = 'close';	// The slider is now empty, also if the dialog is cancelled
					}
					return;
				}
				location.href = '#slider'; // close menu/dropdown
				document.documentElement.classList.add('slider-active');
				slider.classList.add('active');
				slider.scrollTop = 0;
				slider_content.innerHTML = this.response.body.innerHTML;
				data_auto_leave_validation(slider);
				init_update_feed();
				slider_content.querySelectorAll('form').forEach(function (f) {
					f.insertAdjacentHTML('afterbegin', '<input type="hidden" name="slider" value="1" />');
				});
				context.ajax_loading = false;

				window.addEventListener('hashchange', () => {
					if (location.hash.substr(1) === 'slider') {
						// Triggers when slider is closed
						window.addEventListener('hashchange', () => {
							location.hash = 'close';
							slider.querySelectorAll('form').forEach(function (f) { f.reset(); });
							document.documentElement.classList.remove('slider-active');
						}, { once: true });
					}
				}, { once: true });

				slider.dispatchEvent(freshrssSliderLoadEvent);
			};
			req.send();
			return false;
		}
	}
}

function init_slider(slider) {
	window.onclick = open_slider_listener;

	document.getElementById('close-slider').addEventListener('click', close_slider_listener);
	document.querySelector('#slider .toggle_aside').addEventListener('click', close_slider_listener);
	slider.addEventListener('click', ev => {
		if (ev.target.closest('.extension-configure button[type="reset"], .extension-configure input[type="reset"]') && close_slider_listener(ev)) {
			location.hash = 'close';
		}
	});

	if (slider.children.length > 0) {
		const slider_scrollTop = sessionStorage.getItem('FreshRSS_slider_scrollTop');
		if (slider_scrollTop) {
			// After submitting a form of the slider, back to it also when the form action has no `#slider` (e.g. the settings of an extension)
			if (location.hash === '' && slider.classList.contains('active')) {
				location.replace('#slider');
			}
			slider.scrollTop = +slider_scrollTop;
			sessionStorage.removeItem('FreshRSS_slider_scrollTop');
		}
		// Also for forms rendered with the page (e.g. after saving the settings of an extension in the slider)
		slider.querySelectorAll('#slider-content form').forEach(f => {
			f.insertAdjacentHTML('afterbegin', '<input type="hidden" name="slider" value="1" />');
		});
		slider.submitListener = () => sessionStorage.setItem('FreshRSS_slider_scrollTop', slider.scrollTop);
		slider.addEventListener('submit', slider.submitListener);
		slider.dispatchEvent(freshrssSliderLoadEvent);
	}
}

function close_slider_listener(ev) {
	const slider = document.getElementById('slider');
	if (data_leave_validation(slider) || confirm(context.i18n.confirm_exit_slider)) {
		slider.removeEventListener('submit', slider.submitListener);
		return true;
	}
	if (ev) {
		ev.preventDefault();
	}
	return false;
}
// </slider>

// updates href from the input value, with optional prefix/encoding
function updateHref(ev) {
	const urlField = document.getElementById(this.getAttribute('data-input'));
	const rawUrl = urlField.value;
	const prefix = this.getAttribute('data-prefix') || '';
	const shouldEncode = this.getAttribute('data-encode') === '1';
	const url = prefix + (shouldEncode ? encodeURIComponent(rawUrl) : rawUrl);
	if (rawUrl.length > 0) {
		this.href = url;
		return true;
	} else {
		urlField.focus();
		this.removeAttribute('href');
		ev.preventDefault();
		return false;
	}
}

// set event listener on "show url" buttons
function init_url_observers(parent) {
	parent.querySelectorAll('.open-url').forEach(function (btn) {
		btn.addEventListener('mouseover', updateHref);
		btn.addEventListener('click', updateHref);
	});
}

function init_select_observers() {
	document.querySelectorAll('.select-change').forEach(function (s) {
		s.onchange = function (ev) {
			const opt = s.options[s.selectedIndex];
			const url = opt.getAttribute('data-url');
			if (url) {
				s.disabled = true;
				s.value = '';
				if (s.form) {
					s.form.querySelectorAll('[type=submit]').forEach(function (b) {
						b.disabled = true;
					});
				}
				location.href = url;
			}
		};
	});
}

/**
 * Returns true when no input element is changed, false otherwise.
 * When excludeForm is defined, will only report changes outside the specified form.
 */
function data_leave_validation(parent, excludeForm = null) {
	const ds = parent.querySelectorAll('[data-leave-validation]');

	for (let i = ds.length - 1; i >= 0; i--) {
		const input = ds[i];
		if (excludeForm && excludeForm === input.form) {
			continue;
		}
		if (input.type === 'checkbox' || input.type === 'radio') {
			if (input.checked != input.getAttribute('data-leave-validation')) {
				return false;
			}
		} else if (input.value != input.getAttribute('data-leave-validation')) {
			return false;
		}
	}
	return true;
}

/**
 * Automatically sets the `data-leave-validation` attribute for input, textarea, select elements for a given parent, if it's not set already.
 * Ignores elements with the `data-no-leave-validation` attribute set.
 */
function data_auto_leave_validation(parent) {
	parent.querySelectorAll(`[data-auto-leave-validation] input,
													[data-auto-leave-validation] textarea,
													[data-auto-leave-validation] select`).forEach(el => {
		if (el.dataset.leaveValidation || el.dataset.noLeaveValidation) {
			return;
		}

		if (el.type === 'checkbox' || el.type === 'radio') {
			el.dataset.leaveValidation = +el.checked;
		} else if (el.type !== 'hidden') {
			el.dataset.leaveValidation = el.value;
		}
	});
}

// <reauth dialog>
const reauthMarginSeconds = 30;	// Ask a bit before the window ends, to account for the time to submit

/**
 * Set by `init_reauth_dialog()`: `(onSuccess, reasonText, opener)`.
 * @type {?function(function(): void, string, ?HTMLElement=): void}
 */
let show_reauth_dialog = null;

/**
 * Shows the reauthentication dialog if a reauthentication is needed.
 * @param {string} target URL of the action requiring the reauthentication
 * @param {function(): void} onSuccess called after a successful reauthentication
 * @param {?HTMLElement} [opener] kept highlighted under the backdrop (e.g. the menu link)
 * @param {number} [margin] also shown if the window ends within this many seconds
 * @returns {Promise<boolean>} false if not shown: the caller then falls back to the standalone page
 */
async function open_reauth_dialog(target, onSuccess, opener = null, margin = 0) {
	if (!show_reauth_dialog) {
		return false;
	}
	const status = await fetch_reauth_status(target);
	if (!status || status.secondsLeft === null || status.secondsLeft >= margin) {
		return false;	// E.g. the session has expired
	}
	show_reauth_dialog(onSuccess, status.reason, opener);
	return true;
}

/**
 * The reauthentication dialog if the window ends within `reauthMarginSeconds`, otherwise `proceed()` right away.
 * Always asks the server: the page may be an old copy from the HTTP cache.
 * @param {HTMLElement} el the form or link, against a double activation
 */
async function reauth_or_proceed(el, target, proceed, opener = null) {
	if (el.dataset.reauthPending) {
		return;	// Already being checked
	}
	el.dataset.reauthPending = '1';
	const shown = await open_reauth_dialog(target, proceed, opener, reauthMarginSeconds);
	delete el.dataset.reauthPending;
	if (!shown) {
		proceed();	// Still valid, unknown, or e.g. a reauthentication in another tab meanwhile
	}
}

/**
 * Keeps the current look of an element (e.g. hovered or focused) and of its menu item, also under the backdrop of a modal dialog.
 * @param {HTMLElement} el
 * @returns {function(): void} restores the previous style
 */
function freeze_highlight(el) {
	const elements = [el, el.closest('.item')].filter(e => e !== null);
	const properties = ['background-color', 'background-image', 'color', 'text-decoration', 'box-shadow', 'border-color', 'outline'];
	// Read everything before changing anything
	const values = elements.map(e => {
		const computed = getComputedStyle(e);
		return properties.map(p => computed.getPropertyValue(p));
	});
	const saved = elements.map(e => e.style.cssText);
	elements.forEach((e, i) => properties.forEach((p, j) => e.style.setProperty(p, values[i][j])));
	return () => elements.forEach((e, i) => { e.style.cssText = saved[i]; });
}

/**
 * Forms and links marked with `data-reauth` lead to actions requiring a recent reauthentication.
 * If the window has passed (e.g. the page was open for a long time), the password is asked in a dialog,
 * instead of losing what was typed in the form, or leaving the page for the standalone reauthentication page.
 */
function init_reauth_dialog() {
	const dialog = document.getElementById('reauth-dialog');
	// `requestSubmit()` is missing in Safari before 16
	if (!dialog || typeof dialog.showModal !== 'function' || typeof HTMLFormElement.prototype.requestSubmit !== 'function') {
		return;	// The server-side check still applies
	}
	const dialogForm = dialog.querySelector('form');
	const password = dialogForm.querySelector('input[name="passwordPlain"]');
	const dialogSubmit = dialogForm.querySelector('button[type="submit"]');
	const error = dialog.querySelector('.reauth-dialog-error');
	const reason = dialog.querySelector('.reauth-reason');
	let pending = null;	// Called after a successful reauthentication

	// Errors are shown as a notification, moved into the dialog while it is open, to be above the backdrop
	const notif = document.getElementById('notification');
	const notifHome = notif ? { parent: notif.parentNode, next: notif.nextSibling } : null;

	function showError(message) {
		error.textContent = message;
		if (!notif) {
			return;
		}
		if (message) {
			dialog.append(notif);
			closeNotification();	// Otherwise not replaced while another notification is shown
			openNotification(message, 'bad');
		} else if (notif.parentNode === dialog) {
			closeNotification();
			notifHome.parent.insertBefore(notif, notifHome.next);
		}
	}

	function submitAgain(form, submitter) {
		form.dataset.reauthChecked = '1';
		try {
			// The submitter keeps the name, value, and formaction of the button
			form.requestSubmit(submitter && submitter.form === form ? submitter : null);
		} finally {
			// The `submit` event, if any, is dispatched within `requestSubmit()`: none e.g. if a field is now invalid
			delete form.dataset.reauthChecked;
		}
	}

	let opened = null;	// The element that opened the dialog, kept highlighted while it is open

	show_reauth_dialog = function (onSuccess, reasonText, opener = null) {
		pending = onSuccess;	// Reset when the dialog closes
		reason.textContent = reasonText || '';
		reason.hidden = !reasonText;
		if (opener) {
			opened = {
				element: opener,
				restore: freeze_highlight(opener),
				keyboard: opener.matches(':focus-visible'),
			};
		}
		dialog.showModal();
		password.focus();
	};

	// Capture phase, to run before other submit listeners, including for forms loaded later in the slider
	document.addEventListener('submit', function (ev) {
		const form = ev.target;
		if (!(form instanceof HTMLFormElement) || !form.matches('form[data-reauth]')) {
			return;
		}
		if (form.dataset.reauthChecked) {
			delete form.dataset.reauthChecked;
			return;
		}
		ev.preventDefault();
		ev.stopImmediatePropagation();
		const submitter = ev.submitter;
		// The button may submit to another action than the form.
		// Not `form.action`, which a field named `action` replaces (e.g. the buttons on the page of a user)
		const target = submitter && submitter.hasAttribute('formaction')
			? submitter.formAction
			: new URL(form.getAttribute('action') || '', document.baseURI).href;
		reauth_or_proceed(form, target, () => submitAgain(form, submitter));
	}, true);

	document.addEventListener('click', function (ev) {
		const a = reauth_link_of_click(ev);
		if (!a || !reauth_applies) {
			return;
		}
		ev.preventDefault();	// Also keeps the menu open while the dialog is shown, and after cancelling
		const href = a.href;
		reauth_or_proceed(a, href, () => location.assign(href), a);
	});

	dialogForm.addEventListener('submit', async function (ev) {
		ev.preventDefault();
		ev.stopPropagation();	// Not a submission of the page, e.g. for `init_configuration_alert()`
		dialogSubmit.disabled = true;
		try {
			// Regular reauthentication form, with `ajax`: 204 when successful, 403 when the password is wrong or the CSRF token is stale
			const response = await fetch(dialogForm.action, {
				method: 'POST',
				body: new FormData(dialogForm),
				redirect: 'manual',
			});
			if (response.status === 204) {
				const onSuccess = pending;
				dialog.close();
				// As the page may not reload (e.g. a slider); `reauth_time` as when the page was loaded, the timer checks again at the end
				update_reauth_window(+dialog.dataset.reauthTime);
				if (onSuccess) {
					onSuccess();
				}
			} else if (response.status === 403) {
				// A 403 is expected for an invalid password, but the CSRF check can also reject the request,
				const sentCsrf = dialogForm.querySelector('input[name="_csrf"]')?.value ?? '';
				const status = await fetch_reauth_status();
				if (!status || status.csrf !== sentCsrf) {
					// The sent token was stale (and is now refreshed, also in the form behind the dialog)
					showError(error.dataset.failed);
				} else {
					showError(error.dataset.invalid);
					password.value = password.defaultValue;
				}
			} else {
				// E.g. a redirect to the error page, as the CSRF token changed meanwhile: the next attempt uses the new one
				await fetch_reauth_status();
				showError(error.dataset.failed);
			}
		} catch (ex) {
			showError(error.dataset.failed);
		} finally {
			dialogSubmit.disabled = false;
			if (dialog.open) {
				password.focus();	// The disabled button lost the focus
			}
		}
	});

	// Cancel button, Escape key, or click outside the box
	const confirmDiscard = () => reauth_confirm_discard(password, dialog.dataset.confirmDiscard);

	dialog.querySelector('.reauth-dialog-cancel').addEventListener('click', () => {
		if (confirmDiscard()) {
			dialog.close();
		}
	});

	dialog.addEventListener('cancel', ev => {	// Escape key
		if (!confirmDiscard()) {
			ev.preventDefault();
		}
	});

	// Clicks on the backdrop target the dialog itself, outside of its box.
	// The press must also start outside, so that e.g. selecting text and releasing outside does not close it.
	function isOutside(ev) {
		const rect = dialog.getBoundingClientRect();
		return ev.target === dialog &&
			(ev.clientX < rect.left || ev.clientX > rect.right || ev.clientY < rect.top || ev.clientY > rect.bottom);
	}
	let pressedOutside = false;
	dialog.addEventListener('pointerdown', ev => {
		pressedOutside = isOutside(ev);
	});
	dialog.addEventListener('click', ev => {
		if (pressedOutside && isOutside(ev) && confirmDiscard()) {
			dialog.close();
		}
		pressedOutside = false;
	});

	dialog.addEventListener('close', function () {
		pending = null;
		password.value = password.defaultValue;	// E.g. pre-filled on a demo instance
		showError('');
		if (opened) {
			opened.restore();
			// The focus goes back to the opener: after a mouse click, it would stay highlighted in themes styling `:focus`
			if (!opened.keyboard && document.activeElement === opened.element) {
				opened.element.blur();
			}
			opened = null;
		}
	});
}

/**
 * Asks before discarding a password typed by the user: not pre-filled (default value), nor filled in by the password manager
 * of the browser (e.g. Chrome fills in the hidden dialog on page load)
 * @returns {boolean} whether to discard it
 */
function reauth_confirm_discard(password, message) {
	const typed = password.value !== '' && password.value !== password.defaultValue && !is_autofilled(password);
	return !typed || confirm(message);
}

function is_autofilled(input) {
	try {
		return input.matches(':autofill');
	} catch (ex) {	// Older browsers
		return input.matches(':-webkit-autofill');
	}
}

/**
 * Fields marked with `data-no-autofill` (e.g. the master token, or the confirmation of a new password)
 * are not filled in by the browser or a password manager on their own: such a value is replaced by the initial one
 * until the user focuses the field, e.g. to choose a suggestion of the password manager.
 */
function init_no_autofill() {
	const focused = new WeakSet();	// Fields focused by the user
	const watched = el => el instanceof HTMLInputElement && el.matches('input[data-no-autofill]') && !focused.has(el);
	const initial = new WeakMap();	// Not `defaultValue` itself, which a password manager may change too (Browserpass)
	const restore = input => {
		if (!initial.has(input)) {
			initial.set(input, input.defaultValue);
		}
		const value = initial.get(input);
		if (input.defaultValue !== value) {
			input.defaultValue = value;
		}
		if (input.value !== value) {
			input.value = value;
			// Not shown as invalid (`:user-invalid`) until the user focuses it: Firefox counts a change by a script while focused
			input.dataset.autofillUndone = '1';
		}
	};
	const initFields = () => document.querySelectorAll('input[data-no-autofill]').forEach(input => {
		if (focused.has(input)) {
			return;	// E.g. typed in before this runs
		}
		if (input === document.activeElement && !input.dataset.autofillUndone) {
			focused.add(input);	// Focused before this runs
		} else {
			restore(input);	// Filled in before this runs
		}
	});
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initFields);
	} else {
		initFields();
	}
	document.addEventListener('invalid', ev => {	// Shown as invalid after an attempt to submit
		if (ev.target instanceof HTMLInputElement) {
			delete ev.target.dataset.autofillUndone;
		}
	}, true);
	// Only actions of the user count, as a password manager may focus fields with a script (`focus()`),
	// even right after the user clicked somewhere else (so not `navigator.userActivation`)
	const byUser = input => {
		if (watched(input)) {
			focused.add(input);
			delete input.dataset.autofillUndone;
		}
	};
	document.addEventListener('pointerdown', ev => {
		if (ev.isTrusted) {
			byUser(ev.target);
		}
	}, true);
	document.addEventListener('click', ev => {
		if (ev.isTrusted && ev.target instanceof Element) {
			byUser(ev.target.closest('label')?.control);
		}
	}, true);
	let tabbing = false;	// The focus moved by the Tab key: in the same task as the key press
	document.addEventListener('keydown', ev => {
		// Not the events (without any key) sent by Chromium to the fields that it fills in, focused or not
		if (ev.isTrusted && typeof ev.key === 'string' && ev.target === document.activeElement) {
			byUser(ev.target);	// E.g. a down arrow to open the suggestions of the browser
			if (ev.key === 'Tab') {
				tabbing = true;
				setTimeout(() => { tabbing = false; }, 0);
			}
		}
	}, true);
	document.addEventListener('focusin', ev => {
		if (tabbing) {
			byUser(ev.target);
		}
	});
	document.addEventListener('input', ev => {
		const input = ev.target;
		if (!watched(input)) {
			return;
		}
		// The confirmation (`data-confirms`) of a password the user chose, e.g. a generated one the password manager also fills in here
		const confirmed = input.dataset.confirms ? document.getElementById(input.dataset.confirms) : null;
		if (input.value !== '' && confirmed instanceof HTMLInputElement && !watched(confirmed) && input.value === confirmed.value) {
			focused.add(input);
			delete input.dataset.autofillUndone;
		// Typed by the user: events dispatched by a script (e.g. of an extension) are not trusted
		} else if (ev.isTrusted && input === document.activeElement && ev.inputType !== 'insertReplacementText' && !is_autofilled(input)) {
			focused.add(input);
		} else {
			restore(input);
			// Again after the filling: Browserpass sets the value again if the page changed it
			setTimeout(() => {
				if (!watched(input)) {
					return;
				}
				restore(input);
				if (input === document.activeElement) {
					input.blur();	// Not left focused, e.g. by KeePassXC-Browser
				}
			}, 0);
		}
	}, true);
	// Also for a value set without any event; bubbling phase: only on the real submission, after the reauthentication dialog
	document.addEventListener('submit', ev => {
		ev.target.querySelectorAll('input[data-no-autofill]').forEach(input => {
			if (watched(input)) {
				restore(input);
			}
		});
	});
}

/** Cancel link of the standalone reauthentication page */
function init_reauth_page() {
	const cancel = document.querySelector('main.prompt a.reauth-cancel');
	if (!cancel) {
		return;
	}
	const password = cancel.closest('form').querySelector('input[name="passwordPlain"]');
	cancel.addEventListener('click', ev => {
		if (!reauth_confirm_discard(password, cancel.dataset.confirmDiscard)) {
			ev.preventDefault();
		}
	});
}
// </reauth dialog>

function init_2stateButton() {
	const btns = document.getElementsByClassName('btn-state1');
	Array.prototype.forEach.call(btns, function (el) {
		const showState2 = function () {
			document.getElementById(el.dataset.state2Id).classList.add('show');
			el.classList.add('hide');
		};
		if (el.form) {
			// Only on a real submission, not while the reauthentication dialog holds it back
			el.form.addEventListener('submit', ev => {
				if (!ev.defaultPrevented && (!ev.submitter || ev.submitter === el)) {
					showState2();
				}
			});
		} else {
			el.addEventListener('click', showState2);
		}
	});
}

function init_configuration_alert() {
	window.addEventListener('submit', function (e) {
		window.hasSubmit = data_leave_validation(document.body, e.target);
	});
	window.addEventListener('beforeunload', function (e) {
		if (window.hasSubmit) {
			return true;
		}
		if (!data_leave_validation(document.body)) {
			e.preventDefault();
			return false;
		}
	});
}

function init_user_stats() {
	const active = new Set();
	const queue = [];
	const limit = 10;	// Ensure not too many concurrent requests

	const processQueue = () => {
		while (queue.length > 0 && active.size < limit) {
			const row = queue.shift();
			const promise = (async () => {
				row.removeAttribute('data-need-ajax');
				try {
					const username = row.querySelector('.username').textContent.trim();
					const url = '?c=user&a=details&username=' + encodeURIComponent(username) + '&ajax=1';
					const response = await fetch(url);
					const html = await response.text();
					const parser = new DOMParser();
					const doc = parser.parseFromString(html, 'text/html');
					row.querySelector('.feed-count').innerHTML = doc.querySelector('.feed_count').innerHTML;
					row.querySelector('.article-count').innerHTML = doc.querySelector('.article_count').innerHTML;
					row.querySelector('.database-size').innerHTML = doc.querySelector('.database_size').innerHTML;
				} catch (err) {
					console.error('Error fetching user stats', err);
				}
			})();

			promise.finally(() => {
				active.delete(promise);
				processQueue();
			});
			active.add(promise);
		}
	};

	// Retrieve user stats when the row becomes visible
	const timers = new WeakMap();
	const observer = new IntersectionObserver((entries) => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				const timer = setTimeout(() => {
					// But wait a bit to avoid triggering on fast scrolls
					observer.unobserve(entry.target);
					queue.push(entry.target);
					processQueue();
				}, 100);
				timers.set(entry.target, timer);
			} else {
				clearTimeout(timers.get(entry.target));
			}
		});
	});

	document.querySelectorAll('tr[data-need-ajax]').forEach(row => observer.observe(row));
}

function init_enable_notify_button() {
	const notify_button = document.getElementById('html5_enable_notif');
	if (!notify_button) return;
	// it means unsupported in browser
	if (!notifs_html5_is_supported()) {
		notify_button.checked = false;
		return;
	}

	// Not granted, uncheck even if it is saved in server so browser asks for permission
	if (Notification.permission !== 'granted') {
		notify_button.checked = false;
	}

	notify_button.addEventListener('change', async function () {
		if (this.checked) {
			const permission = await Notification.requestPermission();
			context.notifs_html5_permission = permission;
			// Uncheck if user denied
			if (permission !== 'granted') {
				notify_button.checked = false;
			}
		} else {
			// User disabled notifications
			context.notifs_html5_permission = 'denied';
		}
	});
}

function init_extra_afterDOM() {
	if (!window.context) {
		if (window.console) {
			console.log('FreshRSS extra waiting for JS…');
		}
		setTimeout(init_extra_afterDOM, 50);
		return;
	}
	const loginButton = document.querySelector('#loginButton');
	if (loginButton) {
		loginButton.addEventListener('click', forgetOpenCategories);
	}
	init_password_observers(document.body);
	init_password_byte_length_validation(document.body);
	init_select_observers();
	init_configuration_alert();
	init_reauth_dialog();
	init_reauth_page();
	init_2stateButton();
	init_update_feed();
	init_user_stats();
	init_enable_notify_button();

	data_auto_leave_validation(document.body);

	const slider = document.getElementById('slider');
	if (slider) {
		slider.addEventListener('freshrss:slider-load', function (e) {
			init_password_observers(slider);
			init_password_byte_length_validation(slider);
		});
		init_slider(slider);
		init_archiving(slider);
		init_url_observers(slider);
	} else {
		init_display(document.body);
		init_archiving(document.body);
		init_url_observers(document.body);
	}

	if (window.console) {
		console.log('FreshRSS extra init done.');
	}
}

// Before the DOM is loaded: a password manager may fill in fields as soon as they are parsed
init_no_autofill();

if (document.readyState && document.readyState !== 'loading') {
	init_extra_afterDOM();
} else {
	document.addEventListener('DOMContentLoaded', function () {
		if (window.console) {
			console.log('FreshRSS extra waiting for DOMContentLoaded…');
		}
		init_extra_afterDOM();
	}, false);
}
// @license-end
