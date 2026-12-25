/* Quatro Pausas: the open box on the homepage.
   1. The opening arrives once, in about a second: the headline word by word (warm gold settling to cream, like candlelight),
      then the small lines, the labels on the photo and the hint under it. Scrolling down, the opening drifts up and fades.
      If this script comes late (a slow connection), the page has already shown the opening by itself: nothing replays over it.
   2. Further down, the photo and the four pauses stay on screen together. Scrolling moves the camera to each object, dims the
      rest like candlelight, and adds its pause under the ones before it (beside the photo; under it on a phone): the pauses
      arrive one after the other, word by word, and stay. Scrolling back takes them away again, so they replay on the way down.
   3. The labels on the photo and "As quatro pausas" in the menu lead to their pause. Each one is a step in the browser's
      history (Back returns to where you were), an address with #pausa-vela opens on that pause, and the keyboard focus follows.
   Each object's spot on the photo is in the homepage's HTML block: data-camara="x y zoom light" (x, y and light from 0 to 1).
   With "reduce motion" switched on, nothing moves: the pauses appear with a short fade and only the light changes.
   Timings follow the shop's motion language in style.css (:root). Add ?motion to the address to force the full version (for testing). */
(() => {
	const html = document.documentElement;
	const shown = () => html.classList.remove('qp-anima'); // an early script in <head> hid the opening until this one runs
	const root = document.querySelector('.qp-caixa');
	if (!root || !window.gsap || !window.ScrollTrigger) return shown();
	const Split = window.SplitText;
	gsap.registerPlugin(ScrollTrigger, ...(Split ? [Split] : []));

	// The motion language of style.css, in seconds and pixels, and its three easings (arriving, leaving, moving).
	const T = { quick: 0.16, base: 0.24, slow: 0.48, scene: 1.2, words: 0.7, stagger: 0.06, rise: 14 };
	const ARRIVE = 'power2.out';
	const LEAVE = 'power2.in';
	const MOVE = 'power2.inOut';

	const opening = root.querySelector('.qp-abertura-texto');
	const wrap = root.querySelector('.qp-palco-wrap');
	const stage = root.querySelector('.qp-palco');
	const camera = root.querySelector('.qp-palco__camara');
	const below = root.querySelector('.qp-palco__fim');
	const pauses = root.querySelector('.qp-passos');
	const steps = [...root.querySelectorAll('.qp-passo')];
	const spots = [...root.querySelectorAll('.qp-ponto')];
	if (!opening || !wrap || !stage || !camera || !pauses || !steps.length) return shown();

	// Came late? Then the page has already shown the opening by itself (style.css, after 1.6 s): leave it as it is.
	const first = opening.firstElementChild;
	let introDue = !(html.classList.contains('qp-anima') && first && getComputedStyle(first).visibility === 'visible');

	const whole = { x: 0.5, y: 0.5, zoom: 1, light: 0, n: 0 };
	let n = 0;
	const frames = steps.map((step) => {
		const spot = step.id && root.querySelector(`.qp-ponto[href="#${step.id}"]`);
		if (!spot) return { ...whole }; // the closing lines show the whole box again
		const [x, y, zoom, light] = spot.dataset.camara.split(' ').map(Number);
		return { x, y, zoom, light, n: ++n };
	});

	const force = new URLSearchParams(location.search).has('motion');
	const motion = force ? 'all' : '(prefers-reduced-motion: no-preference)';
	const still = force ? 'print' : '(prefers-reduced-motion: reduce)'; // 'print' never matches on screen ('not all and …' would negate the whole query)
	// On a short screen (a phone held sideways) the plain page reads better. Under 1000px the photo sits above the pauses, so it needs more height.
	const tall = (query) => `${query} and (min-width: 1000px) and (min-height: 37.5rem), ${query} and (max-width: 999.98px) and (min-height: 40rem)`;
	const gold = '#f0d49b';
	const words = (el) => (Split && el ? new Split(el, { type: 'words' }) : null); // keeps the heading's text for screen readers (aria-label)
	const mm = gsap.matchMedia();

	// 1. The opening: once per visit.
	mm.add(motion, () => {
		const title = opening.querySelector('h1');
		let split = null;
		if (introDue) {
			introDue = false;
			split = words(title);
			const lines = [...opening.children].filter((el) => el !== title);
			const extras = [...spots, below].filter(Boolean);
			gsap.set(extras, { transition: 'none' }); // the labels' own CSS fades would fight the animation
			gsap.timeline({ defaults: { ease: ARRIVE, duration: T.slow }, onComplete: () => gsap.set(extras, { clearProps: 'opacity,visibility,transform,transition' }) })
				.fromTo(split ? split.words : title, { autoAlpha: 0, y: '0.4em', color: gold },
					{ autoAlpha: 1, y: 0, color: getComputedStyle(title).color, duration: T.words, stagger: T.stagger, clearProps: 'color,transform' })
				.fromTo(lines, { autoAlpha: 0, y: T.rise }, { autoAlpha: 1, y: 0, stagger: T.stagger, clearProps: 'transform' }, 0.2)
				.fromTo(spots, { autoAlpha: 0, scale: 0.85 }, { autoAlpha: 1, scale: 1, stagger: T.stagger }, 0.45)
				.fromTo(below, { autoAlpha: 0, y: 8 }, { autoAlpha: 1, y: 0 }, 0.6);
		}
		shown();

		// Scrolling down, the opening drifts up and fades, handing over to the pauses.
		gsap.to(opening, {
			y: -48, opacity: 0.15, ease: 'none',
			scrollTrigger: { trigger: root, start: 'top top', end: () => `+=${opening.offsetHeight}`, scrub: 0.4 },
		});

		return () => split && split.revert();
	});
	mm.add(still, shown);

	// 2. The tour.
	let fits = () => true; // does the whole list of pauses fit on the screen?
	const tourMedia = gsap.matchMedia();
	tourMedia.add({ full: tall(motion), calm: tall(still) }, (context) => {
		const { full } = context.conditions;
		root.classList.add('is-tour');
		const pista = Object.assign(document.createElement('div'), { className: 'qp-pista' });
		pista.setAttribute('aria-hidden', 'true');
		root.append(pista);
		const last = steps.length - 1;
		const bottomOf = (el) => el.offsetTop + el.offsetHeight;
		const measure = () => {
			// The full list's height first: under 1000px the photo takes what is left of the screen (--palco in style.css).
			const pad = getComputedStyle(pauses);
			root.style.setProperty('--fim-h', `${wrap.offsetHeight - stage.offsetHeight}px`);
			root.style.setProperty('--lista-h', `${Math.ceil(bottomOf(steps[last]) - pauses.firstElementChild.offsetTop + parseFloat(pad.paddingTop) + parseFloat(pad.paddingBottom))}px`);
			root.style.setProperty('--wrap-h', `${wrap.offsetHeight}px`);
		};
		measure();
		const topOf = (el) => parseFloat(getComputedStyle(el).top) || 0;
		fits = () => topOf(pauses) + bottomOf(steps[last]) - pauses.firstElementChild.offsetTop <= innerHeight;
		ScrollTrigger.addEventListener('refreshInit', measure);

		gsap.set(camera, { transformOrigin: '0 0', scale: 1, xPercent: 0, yPercent: 0 });
		gsap.set(stage, { '--lx': '50%', '--ly': '50%', '--lr': 0, '--lo': 0 });
		const heading = [...pauses.children].filter((el) => !steps.includes(el)); // "As quatro pausas" and its line
		gsap.set([...heading, ...steps], { autoAlpha: 0 });
		steps.forEach((step) => step.setAttribute('tabindex', '-1'));
		pauses.setAttribute('tabindex', '-1');

		// Each pause arrives the same way: its title word by word, then its line (or button).
		const splits = full ? steps.map((step) => words(step.querySelector('h3'))) : [];
		const arrivals = steps.map((step, i) => {
			const tl = gsap.timeline({ paused: true, defaults: { ease: ARRIVE } });
			const title = step.querySelector('h3');
			const rest = [...step.children].filter((el) => el !== title);
			if (!full) return tl.fromTo(step.children, { autoAlpha: 0 }, { autoAlpha: 1, duration: T.base });
			const color = getComputedStyle(title || step).color;
			if (title) tl.fromTo(splits[i] ? splits[i].words : title, { autoAlpha: 0, y: '0.45em', color: gold },
				{ autoAlpha: 1, y: 0, color, duration: T.words, stagger: T.stagger }, 0.1);
			return tl.fromTo(rest, { autoAlpha: 0, y: T.rise }, { autoAlpha: 1, y: 0, duration: T.slow, stagger: T.stagger }, title ? 0.3 : 0.1);
		});

		// The camera: the object in the middle, without ever showing past the photo's edges.
		let frame = null;
		const aim = (next) => {
			if (next === frame) return;
			frame = next;
			root.dataset.passo = String(next.n);
			const z = full ? next.zoom : 1;
			const edge = gsap.utils.clamp(100 * (1 - z), 0);
			const tx = edge(50 - next.x * z * 100);
			const ty = edge(50 - next.y * z * 100);
			const light = { '--lx': `${tx + next.x * z * 100}%`, '--ly': `${ty + next.y * z * 100}%`, '--lr': next.light * z * 100, '--lo': next.n ? 1 : 0 };
			if (full) {
				gsap.to(camera, { scale: z, xPercent: tx, yPercent: ty, duration: T.scene, ease: MOVE, overwrite: 'auto' });
				gsap.to(stage, { ...light, duration: T.scene, ease: MOVE, overwrite: 'auto' });
			} else {
				gsap.timeline().to(stage, { '--lo': 0, duration: T.quick, ease: LEAVE, overwrite: 'auto' }).set(stage, { ...light, '--lo': 0 })
					.to(stage, { '--lo': light['--lo'], duration: T.base, ease: ARRIVE });
			}
		};

		// The text: each pause arrives under the ones before it, and they stay. The one the camera is on is the brightest; with
		// the closing lines all of them are bright. Several at once (a jump, a fast scroll) still arrive one after the other.
		let current = -1;
		let focusNext = null; // a label was used: keyboard and screen reader users continue from its pause once it shows
		const begun = steps.map(() => false); // has this pause started to arrive?
		const settle = () => { // only once the reader has arrived at that pause, and it can be seen
			if (focusNext === null || focusNext !== current || want !== current || !begun[current]) return;
			if (getComputedStyle(steps[current]).visibility !== 'visible') return;
			focusNext = null;
			steps[current].focus({ preventScroll: true });
		};
		// Beside the photo the list stays in the middle: it starts lower and moves up a little with each new pause.
		const centre = (smooth) => {
			const beside = full && matchMedia('(min-width: 1000px)').matches;
			const drop = beside ? Math.round((bottomOf(steps[last]) - bottomOf(steps[Math.max(0, current)])) / 2) : 0;
			gsap.to(pauses, { y: drop, duration: smooth ? T.words : 0, ease: MOVE, overwrite: true });
		};
		const show = (i) => {
			if (i !== current) {
				current = i;
				let wait = 0;
				steps.forEach((step, j) => {
					step.classList.toggle('is-ativo', j === i);
					const light = j === i || i === last ? 1 : 0.7;
					if (j > i) {
						begun[j] = false;
						gsap.to(step, { autoAlpha: 0, y: full ? 8 : 0, duration: T.base, ease: LEAVE, overwrite: true });
					} else if (begun[j]) {
						gsap.to(step, { autoAlpha: light, y: 0, duration: T.base, ease: ARRIVE, overwrite: true });
					} else {
						gsap.set(step, { autoAlpha: 0, y: 0, overwrite: true });
						gsap.to(step, { autoAlpha: light, duration: 0.01, delay: wait, onStart: () => { begun[j] = true; arrivals[j].restart(); }, onComplete: settle });
						wait += T.base;
					}
				});
				centre(true);
			}
			settle();
		};
		centre(false);
		const recentre = () => centre(false);
		ScrollTrigger.addEventListener('refresh', recentre);

		// The pauses come into view: "As quatro pausas" arrives, then the first pause. It plays again on every visit:
		// once the reader has scrolled back up past the title, everything waits for the next time.
		let arrived = false;
		let title = null; // the heading's animation
		const split = full ? words(heading[0]) : null;
		if (split) splits.push(split);
		const arrive = () => {
			if (arrived) return;
			arrived = true;
			if (full) {
				if (split) gsap.set(heading[0], { autoAlpha: 1 });
				title = gsap.timeline({ defaults: { ease: ARRIVE } })
					.fromTo(split ? split.words : heading[0], { autoAlpha: 0, y: '0.4em' }, { autoAlpha: 1, y: 0, duration: T.words, stagger: T.stagger })
					.fromTo(heading.slice(1), { autoAlpha: 0, y: T.rise }, { autoAlpha: 1, y: 0, duration: T.slow }, 0.2);
			} else {
				title = gsap.to(heading, { autoAlpha: 1, duration: T.base, ease: ARRIVE });
			}
			sync();
		};
		const reset = () => {
			if (!arrived || scrollY > tour.start) return;
			arrived = false;
			want = -1;
			current = -1;
			begun.fill(false);
			title.kill();
			gsap.set([...heading, ...steps], { autoAlpha: 0, y: 0, overwrite: true });
			steps.forEach((step) => step.classList.remove('is-ativo'));
		};
		const watcher = new IntersectionObserver((seen) => {
			const { isIntersecting, boundingClientRect } = seen[seen.length - 1];
			if (isIntersecting) arrive();
			else if (boundingClientRect.top > innerHeight / 2) reset(); // it left through the bottom of the screen
		}, { rootMargin: '0px 0px -15% 0px' });
		if (heading[0]) watcher.observe(heading[0]);

		// Scrolling through the tour: the distance is split into one part per pause (four objects, then the closing lines).
		let want = -1;
		const sync = () => {
			aim(want < 0 ? whole : frames[want]);
			if (arrived) show(Math.max(0, want));
		};
		const tour = ScrollTrigger.create({
			trigger: pista,
			start: () => `top ${topOf(wrap)}`,
			end: () => `bottom ${topOf(pauses) + pauses.offsetHeight}`,
			onUpdate: (self) => {
				want = self.progress > 0 ? Math.min(steps.length - 1, Math.floor(self.progress * steps.length)) : -1;
				if (want >= 0) arrive();
				sync();
			},
		});
		aim(whole);

		// 3. Links to a pause: the labels on the photo, "As quatro pausas" in the menu (-1), or an address ending in #pausa-….
		const stepOf = (hash) => {
			const id = decodeURIComponent((hash || '').slice(1));
			if (!id) return null;
			if (id === pauses.id) return -1;
			const i = steps.findIndex((step) => step.id === id);
			return i < 0 ? null : i;
		};
		const inSlot = (i) => want === Math.max(0, i);
		const jump = (i, smooth) => {
			const y = i < 0 ? tour.start + 2 : tour.start + ((i + 0.5) / steps.length) * (tour.end - tour.start);
			scrollTo({ top: Math.round(y), behavior: smooth && full ? 'smooth' : 'instant' }); // 'instant': Blocksy makes plain scrolling smooth
		};
		const go = (i, smooth, focus = true) => {
			if (i < 0) {
				jump(i, smooth);
				if (focus) pauses.focus({ preventScroll: true });
				return;
			}
			if (i === current && inSlot(i)) {
				if (focus) steps[i].focus({ preventScroll: true });
				return;
			}
			focusNext = focus ? i : null;
			jump(i, smooth);
		};
		const onClick = (event) => {
			if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
			const link = event.target.closest('a[href*="#"]');
			// Same rule as Blocksy's menu drawer, which closes itself only for a link to this very address: then the two always agree.
			if (!link || link.href.split('#')[0] !== location.href.split('#')[0]) return;
			const i = stepOf(link.hash);
			if (i === null) return;
			event.preventDefault();
			if (location.hash !== link.hash) history.pushState(null, '', link.hash); // Back returns to where the reader was
			go(i, true);
		};
		// Back and Forward restore the place by themselves; a hash typed in the address bar still needs taking there.
		const onHash = () => {
			const i = stepOf(location.hash);
			if (i !== null && !inSlot(i)) go(i, false);
		};
		// Tabbing into a hidden pause (the closing button) brings its part of the tour on screen.
		const onFocus = (event) => {
			const i = steps.findIndex((step) => step.contains(event.target));
			if (i >= 0 && i !== current && event.target !== steps[i]) jump(i, false);
		};
		document.addEventListener('click', onClick);
		addEventListener('hashchange', onHash);
		pauses.addEventListener('focusin', onFocus);

		// Arriving from a link such as /#pausa-bases: open on that pause (a reload or Back keeps the browser's own place).
		const visit = performance.getEntriesByType('navigation')[0];
		let moved = false;
		const mark = () => { moved = true; };
		const land = () => {
			const i = stepOf(location.hash);
			if (i !== null && !moved && !inSlot(i)) go(i, false, false);
		};
		const deepLink = (!visit || visit.type === 'navigate') && stepOf(location.hash) !== null;
		if (deepLink) {
			['wheel', 'touchstart', 'keydown'].forEach((type) => addEventListener(type, mark, { once: true, passive: true }));
			requestAnimationFrame(land);
			ScrollTrigger.addEventListener('refresh', land); // fonts and photos settle the page's height: land again until the reader moves
		}

		return () => {
			document.removeEventListener('click', onClick);
			removeEventListener('hashchange', onHash);
			pauses.removeEventListener('focusin', onFocus);
			if (deepLink) {
				ScrollTrigger.removeEventListener('refresh', land);
				['wheel', 'touchstart', 'keydown'].forEach((type) => removeEventListener(type, mark));
			}
			ScrollTrigger.removeEventListener('refreshInit', measure);
			ScrollTrigger.removeEventListener('refresh', recentre);
			watcher.disconnect();
			splits.forEach((split) => split && split.revert());
			fits = () => true;
			pista.remove();
			root.classList.remove('is-tour');
			delete root.dataset.passo;
			['--wrap-h', '--fim-h', '--lista-h'].forEach((prop) => root.style.removeProperty(prop));
			gsap.killTweensOf(pauses);
			gsap.set(pauses, { clearProps: 'transform' });
			steps.forEach((step) => { step.classList.remove('is-ativo'); step.removeAttribute('tabindex'); });
			pauses.removeAttribute('tabindex');
			gsap.set(camera, { clearProps: 'transform,transformOrigin' });
			['--lx', '--ly', '--lr', '--lo'].forEach((prop) => stage.style.removeProperty(prop));
		};
	});

	// Fonts change the text's height: measure again once they have loaded. If the whole list still doesn't fit on the screen
	// (very large text, for example), the plain page shows it all instead.
	if (document.fonts) document.fonts.ready.then(() => {
		ScrollTrigger.refresh();
		if (!fits()) tourMedia.revert();
	});
})();
