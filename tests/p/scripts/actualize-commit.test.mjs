import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

const source = readFileSync(new URL('../../../p/scripts/main.js', import.meta.url), 'utf8');
const script = [
	source.slice(source.indexOf('function xmlHttpRequestJson('), source.indexOf('// </Utils>')),
	source.slice(source.indexOf('function badAjax('), source.indexOf('function needsScroll(')),
	source.slice(source.indexOf('// <actualize>'), source.indexOf('// </actualize>')),
].join('\n');

function setup(auto = false) {
	const requests = [];
	const notifications = [];
	let reloads = 0;
	let progress = null;
	const button = { click() { return this.onclick(); } };
	const context = {
		ajax_loading: false,
		auto_actualize_feeds: auto,
		nb_parallel_refresh: 1,
		csrf: 'test',
		i18n: { notif_request_failed: 'Request failed' },
	};
	class XMLHttpRequest {
		open(method, url) { this.url = url; }
		setRequestHeader() {}
		send() { requests.push(this); }
		finish(status, response = {}) {
			this.status = status;
			this.response = response;
			if (status === 0) this.onerror?.();
			else this.onload?.();
			this.onloadend?.();
		}
	}
	const runtime = vm.createContext({
		context,
		XMLHttpRequest,
		URLSearchParams,
		window: { location: { search: '' } },
		document: {
			getElementById(id) { return id === 'actualize' ? button : progress; },
			body: {
				insertAdjacentHTML() {
					progress = {
						querySelector() { return { innerHTML: '' }; },
						remove() { progress = null; },
					};
				},
			},
		},
		openNotification(message, type) { notifications.push(type); },
		delayedFunction(callback) { callback(); },
		location: { reload() { reloads++; } },
	});
	vm.runInContext(script + '\ninit_actualize();', runtime);
	return { button, context, requests, notifications, runtime, get reloads() { return reloads; }, get progress() { return progress; } };
}

for (const withFeeds of [false, true]) {
	for (const status of [200, 500, 0]) {
		test(`final commit status ${status}, ${withFeeds ? 'after updating a feed' : 'without feeds'}`, () => {
			const app = setup();
			app.button.click();
			app.requests[0].finish(200, {
				categories: [],
				feeds: withFeeds ? [{ url: '/feed', title: 'Feed' }] : [],
			});
			if (withFeeds) app.requests[1].finish(200);
			const commit = app.requests.at(-1);
			assert.match(commit.url, /id=-1/);
			const count = app.requests.length;
			app.button.click();
			assert.equal(app.requests.length, count, 'ignore clicks while the commit is pending');
			commit.finish(status);

			if (status === 200) {
				assert.equal(app.reloads, withFeeds ? 1 : 0);
				assert.equal(app.notifications.includes('bad'), false);
				assert.equal(vm.runInContext('feeds_processed', app.runtime), 0);
				if (!withFeeds) assert.equal(app.context.ajax_loading, false);
			} else {
				assert.equal(app.reloads, 0, 'a failed commit must not reload as though it succeeded');
				assert.equal(app.notifications.filter(type => type === 'bad').length, 1);
				assert.equal(app.context.ajax_loading, false);
				assert.equal(app.progress, null);
				assert.equal(vm.runInContext('feeds_processed', app.runtime), withFeeds ? 1 : 0);
				app.button.click();
				assert.equal(app.requests.length, count + 1, 'allow retry after failure');
				app.requests.at(-1).finish(200, { categories: [], feeds: [] });
				app.requests.at(-1).finish(200);
				assert.equal(app.context.ajax_loading, false, 'retry can complete successfully');
				assert.equal(app.reloads, withFeeds ? 1 : 0);
			}
		});
	}
}

test('retry an automatic refresh commit even when no feeds are due, retaining uncommitted state until success', () => {
	const app = setup(true);
	app.requests[0].finish(200, { categories: [], feeds: [{ url: '/feed', title: 'Feed' }] });
	app.requests[1].finish(200);
	app.requests[2].finish(500);
	for (const status of [0, 200]) {
		app.button.click();
		app.requests.at(-1).finish(200, { categories: [], feeds: [] });
		const commit = app.requests.at(-1);
		assert.match(commit.url, /id=-1/, 'the first retry must send the commit request');
		assert.equal(vm.runInContext('feeds_processed', app.runtime), 1);
		commit.finish(status);
		assert.equal(vm.runInContext('feeds_processed', app.runtime), status === 200 ? 0 : 1);
		assert.equal(app.reloads, status === 200 ? 1 : 0);
	}
});
