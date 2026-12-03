(function () {
	'use strict';

	var modal;

	function readItems(root) {
		var node = root.querySelector('.cps-data');
		if (!node) {
			return [];
		}
		try {
			return JSON.parse(node.textContent || '[]');
		} catch (error) {
			return [];
		}
	}

	function findItem(items, id) {
		return items.filter(function (item) {
			return String(item.id) === String(id);
		})[0];
	}

	function ensureModal() {
		if (modal) {
			return modal;
		}
		modal = document.createElement('div');
		modal.className = 'cps-modal fixed inset-0 z-[100000] grid place-items-center bg-black/70 p-6';
		modal.hidden = true;
		modal.innerHTML = '<div class="cps-modal__dialog relative w-full max-w-4xl max-h-[90vh] overflow-auto bg-white p-6 text-zinc-900" role="dialog" aria-modal="true"><button class="cps-modal__close float-right inline-flex size-9 cursor-pointer items-center justify-center rounded-full border-0 bg-transparent text-zinc-900" type="button" aria-label="Close"><svg class="size-5" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></button><img class="cps-modal__slide aspect-video w-full object-cover bg-zinc-200" alt="" /><h2 class="cps-modal__title mt-4 text-2xl font-semibold"></h2><p class="cps-modal__meta text-sm text-zinc-500"></p><p class="cps-modal__text"></p><p class="cps-modal__link"></p></div>';
		document.body.appendChild(modal);
		modal.addEventListener('click', function (event) {
			if (event.target === modal || event.target.closest('.cps-modal__close')) {
				modal.hidden = true;
			}
		});
		return modal;
	}

	function openModal(item) {
		var box = ensureModal();
		var images = item.gallery && item.gallery.length ? item.gallery.slice() : [];
		if (item.thumb && images.indexOf(item.thumb) === -1) {
			images.unshift(item.thumb);
		}
		var slide = box.querySelector('.cps-modal__slide');
		var show = function () {
			if (!images.length) {
				slide.removeAttribute('src');
				return;
			}
			slide.src = images[index];
			slide.alt = item.title || '';
		};
		show();
		box.querySelector('.cps-modal__title').textContent = item.title || '';
		box.querySelector('.cps-modal__meta').textContent = [item.client, item.year].filter(Boolean).join(' · ');
		box.querySelector('.cps-modal__text').textContent = item.content || item.excerpt || '';
		var link = box.querySelector('.cps-modal__link');
		link.textContent = '';
		if (item.url) {
			var anchor = document.createElement('a');
			anchor.href = item.url;
			anchor.target = '_blank';
			anchor.rel = 'noopener noreferrer';
			anchor.className = 'inline-flex rounded-full bg-zinc-900 px-4 py-2 text-sm text-white no-underline';
			anchor.textContent = 'Visit project';
			link.appendChild(anchor);
		}
		box.hidden = false;
	}

	function cardHtml(item, uid) {
		var badges = (item.categories || []).concat(item.types || []).join(' · ');
		var article = document.createElement('article');
		article.id = uid + '-item-' + item.id;
		article.className = 'cps__card group flex flex-col gap-4';
		var media = document.createElement('a');
		media.className = 'cps__media relative block aspect-video overflow-hidden rounded-2xl bg-zinc-200';
		media.href = item.permalink;
		if (item.thumb) {
			var img = document.createElement('img');
			img.src = item.thumb;
			img.className = 'h-full w-full object-cover transition duration-300 group-hover:scale-105';
			img.alt = item.title || '';
			media.appendChild(img);
		}
		if (item.company || item.company_logo) {
			var source = document.createElement('span');
			source.className = 'cps__source absolute left-3 top-3 z-10 m-0 inline-flex w-fit items-center gap-1.5 rounded-full bg-zinc-900 px-2.5 py-1 text-xs text-white';
			if (item.company_logo) {
				var logo = document.createElement('img');
				logo.className = 'size-4 object-contain';
				logo.src = item.company_logo;
				logo.alt = '';
				source.appendChild(logo);
			}
			if (item.company) {
				var name = document.createElement('span');
				name.textContent = item.company;
				source.appendChild(name);
			}
			media.appendChild(source);
		}
		if (item.pinned) {
			var pin = document.createElement('span');
			pin.className = 'cps__pin absolute right-3 top-3 z-10 inline-flex size-8 items-center justify-center rounded-full bg-zinc-900 text-white';
			pin.setAttribute('aria-label', 'ปักหมุด');
			pin.innerHTML = '<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 3 2.4 5.4 5.9.6-4.5 3.9 1.3 5.8L12 16.2 6.9 18.7l1.3-5.8L3.7 9l5.9-.6L12 3Z"/></svg>';
			media.appendChild(pin);
		}
		var body = document.createElement('div');
		body.className = 'cps__body flex flex-col gap-2 px-1';
		if (badges) {
			var badge = document.createElement('p');
			badge.className = 'cps__badges m-0 text-[0.68rem] uppercase leading-relaxed tracking-[0.12em] text-zinc-400';
			badge.textContent = badges;
			body.appendChild(badge);
		}
		var title = document.createElement('h3');
		title.className = 'cps__title m-0 text-base font-semibold leading-snug';
		var titleLink = document.createElement('a');
		titleLink.className = 'text-inherit no-underline';
		titleLink.href = item.permalink;
		titleLink.textContent = item.title || '';
		title.appendChild(titleLink);
		body.appendChild(title);
		if (Array.isArray(item.tech_stacks) && item.tech_stacks.length) {
			var stacksWrap = document.createElement('div');
			stacksWrap.id = uid + '-stacks-' + item.id;
			stacksWrap.className = 'cps__stacks flex flex-nowrap items-center gap-1.5 overflow-hidden pt-0.5';
			item.tech_stacks.forEach(function (st) {
				if (!st || !st.name) {
					return;
				}
				var badgeEl = document.createElement('span');
				badgeEl.className = 'cps__stack-icon inline-flex size-7 shrink-0 items-center justify-center rounded-lg transition hover:scale-110';
				badgeEl.style.backgroundColor = '#F1F5F9';
				badgeEl.style.color = '#334155';
				badgeEl.title = st.name;
				badgeEl.setAttribute('aria-label', st.name);
				var abbrText = String(st.name).replace(/[^a-zA-Z0-9]/g, '').substring(0, 3).toUpperCase() || 'DEV';
				if (st.icon_url) {
					var iconImg = document.createElement('img');
					iconImg.src = st.icon_url;
					iconImg.width = 16;
					iconImg.height = 16;
					iconImg.alt = st.name;
					iconImg.className = 'size-4 shrink-0 object-contain';
					iconImg.loading = 'lazy';
					iconImg.addEventListener('error', function () {
						var fallback = document.createElement('span');
						fallback.style.fontWeight = '800';
						fallback.style.fontSize = '10px';
						fallback.style.lineHeight = '1';
						fallback.textContent = abbrText;
						if (iconImg.parentNode) {
							iconImg.parentNode.replaceChild(fallback, iconImg);
						}
					});
					badgeEl.appendChild(iconImg);
				} else if (st.icon_class) {
					var iconI = document.createElement('i');
					iconI.className = st.icon_class + ' text-sm leading-none';
					iconI.setAttribute('aria-hidden', 'true');
					badgeEl.appendChild(iconI);
				} else {
					var abbrSpan = document.createElement('span');
					abbrSpan.style.fontWeight = '800';
					abbrSpan.style.fontSize = '10px';
					abbrSpan.style.lineHeight = '1';
					abbrSpan.textContent = abbrText;
					badgeEl.appendChild(abbrSpan);
				}
				stacksWrap.appendChild(badgeEl);
			});
			body.appendChild(stacksWrap);
		}
		if (item.client) {
			var client = document.createElement('p');
			client.className = 'cps__client m-0 text-sm leading-relaxed text-zinc-500';
			client.textContent = item.client;
			body.appendChild(client);
		}
		var button = document.createElement('button');
		button.className = 'cps__quick ml-auto mt-1 w-fit border-0 bg-transparent p-0 text-xs font-normal text-zinc-900 underline decoration-1 underline-offset-4';
		button.type = 'button';
		button.dataset.id = String(item.id);
		button.textContent = 'Quick view';
		body.appendChild(button);
		article.appendChild(media);
		article.appendChild(body);
		return article;
	}

	function boot(root) {
		var configNode = root.getAttribute('data-config');
		var config = {};
		try {
			config = JSON.parse(configNode || '{}');
		} catch (error) {
			config = {};
		}
		var items = readItems(root);
		var grid = root.querySelector('.cps__grid');
		var empty = root.querySelector('.cps__empty');
		var count = root.querySelector('.cps__count');
		var reset = root.querySelector('.cps__reset');
		var skeleton = root.querySelector('.cps__skeleton');
		function splitList(value) {
			return value ? String(value).split(',').map(function (part) { return part.trim(); }).filter(Boolean) : [];
		}

		var pages = root.querySelector('.cps__pages');
		var state = {
			category: splitList(config.category),
			type: splitList(config.type),
			company: splitList(config.company),
			search: config.search || '',
			page: config.page || 1
		};

		function filtersActive() {
			return !!(state.category.length || state.type.length || state.company.length || state.search);
		}

		function syncUrl() {
			var params = new URLSearchParams(window.location.search);
			var map = { category: 'p_cat', type: 'p_type', company: 'p_company', search: 'p_q' };
			Object.keys(map).forEach(function (key) {
				var value = key === 'search' ? state.search : state[key].join(',');
				if (value) {
					params.set(map[key], value);
				} else {
					params.delete(map[key]);
				}
			});
			if (state.page > 1) {
				params.set('p_page', String(state.page));
			} else {
				params.delete('p_page');
			}
			var next = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
			window.history.pushState(state, '', next);
		}

		function pageWindow(current, total) {
			if (total <= 7) {
				var all = [];
				for (var n = 1; n <= total; n++) {
					all.push(n);
				}
				return all;
			}
			var start = Math.max(2, current - 1);
			var end = Math.min(total - 1, current + 1);
			var list = [1];
			if (start > 2) {
				list.push('…');
			}
			for (var i = start; i <= end; i++) {
				list.push(i);
			}
			if (end < total - 1) {
				list.push('…');
			}
			list.push(total);
			return list;
		}

		function pageButton(label, target, active, disabled) {
			var button = document.createElement('button');
			button.type = 'button';
			button.className = 'inline-flex h-10 min-w-10 items-center justify-center gap-1.5 rounded-full border px-3 text-sm ' + (active ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-200 bg-white text-zinc-900 hover:border-zinc-900') + (disabled ? ' cursor-not-allowed opacity-40' : ' cursor-pointer');
			button.innerHTML = label;
			if (disabled) {
				button.disabled = true;
			} else {
				button.dataset.page = String(target);
			}
			return button;
		}

		function paintPages(page, totalPages) {
			if (!pages) {
				return;
			}
			pages.textContent = '';
			if (totalPages <= 1) {
				return;
			}
			var prev = pageButton('<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6 9 12l6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Previous</span>', page - 1, false, page <= 1);
			var next = pageButton('<span>Next</span><svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>', page + 1, false, page >= totalPages);
			var group = document.createElement('div');
			group.className = 'flex flex-wrap items-center justify-center gap-1.5';
			pageWindow(page, totalPages).forEach(function (item) {
				if (item === '…') {
					var gap = document.createElement('span');
					gap.className = 'px-1 text-sm text-zinc-400';
					gap.textContent = '…';
					group.appendChild(gap);
					return;
				}
				group.appendChild(pageButton(String(item), item, item === page, false));
			});
			pages.appendChild(prev);
			pages.appendChild(group);
			pages.appendChild(next);
		}

		function paint(list, total, page, totalPages) {
			grid.textContent = '';
			list.forEach(function (item) {
				grid.appendChild(cardHtml(item, root.id));
			});
			items = list;
			var data = root.querySelector('.cps-data');
			if (data) {
				data.textContent = JSON.stringify(list);
			}
			empty.hidden = list.length > 0;
			var start = total ? ((page - 1) * (config.perPage || 9)) + 1 : 0;
			var end = start ? start + list.length - 1 : 0;
			count.textContent = 'Showing ' + start + '–' + end + ' of ' + total + ' projects';
			if (reset) {
				reset.hidden = !filtersActive();
			}
			paintPages(page, totalPages);
			fitAllCardStacks(root);
		}

		function load() {
			skeleton.hidden = false;
			grid.hidden = true;
			var url = new URL(config.rest, window.location.origin);
			url.searchParams.set('per_page', String(config.perPage || 9));
			url.searchParams.set('paged', String(state.page || 1));
			if (state.category.length) {
				url.searchParams.set('category', state.category.join(','));
			}
			if (state.type.length) {
				url.searchParams.set('type', state.type.join(','));
			}
			if (state.company.length) {
				url.searchParams.set('company', state.company.join(','));
			}
			if (state.search) {
				url.searchParams.set('search', state.search);
			}
			window.fetch(url.toString(), { headers: { Accept: 'application/json' } })
				.then(function (response) { return response.json(); })
				.then(function (payload) {
					paint(payload.items || [], payload.total || 0, payload.page || 1, payload.pages || 1);
				})
				.catch(function () {
					empty.hidden = false;
					empty.textContent = 'Could not load projects.';
				})
				.finally(function () {
					skeleton.hidden = true;
					grid.hidden = false;
				});
		}

		function readChecks(key) {
			return Array.prototype.map.call(root.querySelectorAll('[data-filter="' + key + '"]:checked'), function (box) {
				return box.value;
			});
		}

		root.addEventListener('change', function (event) {
			var box = event.target.closest('[data-filter]');
			if (!box || box.type !== 'checkbox' || !root.contains(box)) {
				return;
			}
			var key = box.getAttribute('data-filter');
			state[key] = readChecks(key);
			state.page = 1;
			syncUrl();
			load();
		});

		root.addEventListener('click', function (event) {
			var quick = event.target.closest('.cps__quick');
			var pageButton = event.target.closest('[data-page]');
			if (quick) {
				var item = findItem(items, quick.getAttribute('data-id'));
				if (item) {
					openModal(item);
				}
			}
			if (pageButton && pages && pages.contains(pageButton)) {
				state.page = parseInt(pageButton.getAttribute('data-page'), 10) || 1;
				syncUrl();
				load();
				root.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
			if (event.target === reset) {
				state.category = [];
				state.type = [];
				state.company = [];
				state.search = '';
				state.page = 1;
				var search = root.querySelector('[data-filter-search]');
				if (search) {
					search.value = '';
				}
				root.querySelectorAll('[data-filter]').forEach(function (box) {
					box.checked = false;
				});
				syncUrl();
				load();
			}
		});

		var searchInput = root.querySelector('[data-filter-search]');
		if (searchInput) {
			var timer;
			searchInput.addEventListener('input', function () {
				window.clearTimeout(timer);
				timer = window.setTimeout(function () {
					state.search = searchInput.value.trim();
					state.page = 1;
					syncUrl();
					load();
				}, 300);
			});
		}

		var filterPop = root.querySelector('[data-filter-pop]');
		function setFilterPop(open) {
			if (!filterPop) {
				return;
			}
			var narrow = window.matchMedia('(max-width: 1023px)').matches;
			filterPop.classList.toggle('max-lg:hidden', !open);
			filterPop.classList.toggle('max-lg:flex', open && narrow);
			document.body.classList.toggle('overflow-hidden', open && narrow);
		}
		root.addEventListener('click', function (event) {
			if (event.target.closest('[data-filter-open]')) {
				setFilterPop(true);
			}
			if (event.target.closest('[data-filter-close]')) {
				setFilterPop(false);
			}
			if (filterPop && event.target === filterPop) {
				setFilterPop(false);
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				setFilterPop(false);
			}
		});
		paintPages(state.page, config.pages || 1);
	}

	function fitCardStacks(wrap) {
		if (!wrap) {
			return;
		}
		var more = wrap.querySelector('.cps__stack-more');
		if (more) {
			more.remove();
		}
		var badges = Array.prototype.slice.call(wrap.querySelectorAll('.cps__stack-icon'));
		if (!badges.length) {
			return;
		}
		badges.forEach(function (b) {
			b.style.display = '';
		});
		var maxW = wrap.clientWidth;
		if (!maxW || wrap.scrollWidth <= maxW) {
			return;
		}
		var reserve = 38;
		var hiddenNames = [];
		var wrapLeft = wrap.getBoundingClientRect().left;
		badges.forEach(function (b, idx) {
			var rect = b.getBoundingClientRect();
			var right = rect.right - wrapLeft;
			if (idx > 0 && right > (maxW - reserve)) {
				b.style.display = 'none';
				hiddenNames.push(b.getAttribute('title') || b.getAttribute('aria-label') || '');
			}
		});
		if (hiddenNames.length) {
			var pill = document.createElement('span');
			pill.className = 'cps__stack-more inline-flex h-7 min-w-7 shrink-0 items-center justify-center rounded-lg bg-zinc-100 px-1.5 text-xs font-semibold text-zinc-600';
			pill.textContent = '+' + hiddenNames.length;
			pill.title = hiddenNames.filter(Boolean).join(', ');
			pill.setAttribute('aria-label', '+' + hiddenNames.length + ' more');
			wrap.appendChild(pill);
		}
	}

	function fitAllCardStacks(scope) {
		var root = scope || document;
		root.querySelectorAll('.cps__card .cps__stacks').forEach(fitCardStacks);
	}

	document.querySelectorAll('.cps').forEach(boot);
	fitAllCardStacks(document);

	var resizeTimer;
	window.addEventListener('resize', function () {
		window.clearTimeout(resizeTimer);
		resizeTimer = window.setTimeout(function () {
			fitAllCardStacks(document);
		}, 120);
	});
})();
