import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import { runInNewContext } from 'node:vm';

const main = readFileSync(new URL('../p/scripts/main.js', import.meta.url), 'utf8');

for (const [name, fail] of [
	['HTTP 503', (request) => { request.status = 503; request.onload(); }],
	['an invalid JSON response', (request) => { request.status = 200; request.onload(); }],
	['a network error', (request) => { request.onerror?.(); }],
]) {
	test(`the toolbar can retry a feed refresh after ${name}`, () => {
		const requests = [];
		const notifications = [];
		const actualize = { click() { this.onclick(); } };
		const context = { i18n: { notif_request_failed: 'Request failed' }, icons: { read: '', unread: '' } };
		const document = {
			readyState: 'loading',
			scrollingElement: {},
			addEventListener() {},
			dispatchEvent() {},
			getElementById(id) {
				if (id === 'jsonVars') return { innerHTML: JSON.stringify({ context, i18n: context.i18n, icons: context.icons, shortcuts: {} }) };
				if (id === 'actualize') return actualize;
			},
		};
		class XMLHttpRequest {
			open(method, url) { this.method = method; this.url = url; }
			setRequestHeader() {}
			send() { requests.push(this); }
		}
		runInNewContext(main + '\nopenNotification = (text) => notifications.push(text);\ninit_actualize();', {
			document,
			history: {},
			window: { location: { search: '' } },
			NodeList: class {},
			Element: class {},
			Event,
			URLSearchParams,
			XMLHttpRequest,
			notifications,
		});

		actualize.click();
		actualize.click();
		assert.equal(requests.length, 1, 'ignore repeat clicks while the request is pending');
		fail(requests[0]);
		actualize.click();
		assert.equal(requests.length, 2, 'a click after failure must send a new request without a page reload');
		assert.equal(requests[1].url, './?c=javascript&a=actualize');
		assert.deepEqual(notifications, ['Request failed']);
	});
}
