import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import timers from 'node:timers';
import { runInNewContext } from 'node:vm';

const main = readFileSync(new URL('../../p/scripts/main.js', import.meta.url), 'utf8');

function refresh(t, delay) {
	t.mock.timers.enable({ apis: ['Date', 'setTimeout'] });
	const requests = [];
	const config = { context: { nb_parallel_refresh: 3, refresh_delay: delay }, shortcuts: {}, icons: {} };
	const page = {
		Date,
		setTimeout: timers.setTimeout,
		NodeList: class {},
		Element: class {},
		Event: class {},
		history: {},
		window: {},
		document: {
			scrollingElement: {},
			addEventListener() {},
			dispatchEvent() {},
			getElementById(id) {
				if (id === 'jsonVars') return { innerHTML: JSON.stringify(config) };
				return id === 'actualizeProgress' ? { querySelector: () => ({}) } : null;
			},
		},
		XMLHttpRequest: class {
			status = 200;
			open(method, url) { this.url = url; }
			setRequestHeader() {}
			send() { requests.push({ at: Date.now(), url: this.url, finish: () => this.onloadend() }); }
		},
	};
	runInNewContext(main, page);
	return { page, requests };
}

for (const delay of [0, 0.1]) {
	test('parallel feed refresh with a delay of ' + delay + ' seconds', t => {
		const { page, requests } = refresh(t, delay);
		page.refreshFeeds({ feeds: [1, 2, 3, 4].map(url => ({ url })) });
		const ms = delay * 1000;
		assert.equal(requests.length, delay ? 1 : 3);
		t.mock.timers.tick(ms);
		t.mock.timers.tick(ms);
		assert.equal(requests.length, 3);
		requests[0].finish();
		t.mock.timers.tick(ms);
		assert.deepEqual(requests.map(r => r.at), [0, ms, 2 * ms, 3 * ms]);
		for (const request of requests.slice(1)) request.finish();
		assert.match(requests[4].url, /id=-1/);
	});
}

test('idle workers do not add a delay between OPML and feeds', t => {
	const { page, requests } = refresh(t, 1);
	page.refreshDynamicOpmls({ categories: [{ url: 'opml' }] }, () => page.refreshFeeds({ feeds: [{ url: 'feed' }] }));
	requests[0].finish();
	t.mock.timers.tick(1000);
	assert.deepEqual(requests.map(r => [r.url, r.at]), [['opml', 0], ['feed', 1000]]);
});
