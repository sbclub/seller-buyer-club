/**
 * Home page motion ("Enterprise Editorial" design). The page is complete without it:
 * numbers, answers and panels are all in the HTML. Effects stay off for people who
 * ask their device for reduced motion.
 */
document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const clamp = (value, min = 0, max = 1) => Math.max(min, Math.min(max, value));
    const all = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const onScroll = [];

    setUpMenuPill();
    setUpSlot();
    setUpHero();
    setUpStatement();
    all('[data-tabs]').forEach(setUpTabs);
    setUpStack();
    const map = setUpMap();
    setUpRail();
    setUpCta();
    setUpFaq();
    setUpReveal();

    if (!reduceMotion) {
        let waiting = false;
        const update = () => {
            waiting = false;
            onScroll.forEach((effect) => effect());
        };
        const request = () => {
            if (!waiting) {
                waiting = true;
                requestAnimationFrame(update);
            }
        };
        addEventListener('scroll', request, { passive: true });
        addEventListener('resize', request);
        update();
    }

    /** White pill behind the header link under the pointer. */
    function setUpMenuPill() {
        const menu = document.querySelector('.sbc-navbar .navbar-nav');
        if (!menu) {
            return;
        }
        all(':scope > .nav-item', menu).forEach((item) => item.addEventListener('mouseenter', () => {
            menu.style.setProperty('--pill-w', `${item.offsetWidth}px`);
            menu.style.setProperty('--pill-x', `${item.offsetLeft}px`);
            menu.style.setProperty('--pill-o', '1');
        }));
        menu.addEventListener('mouseleave', () => menu.style.setProperty('--pill-o', '0'));
    }

    /** Rolling product word in the headline. The last word repeats the first, so the loop has no seam. */
    function setUpSlot() {
        const slot = document.querySelector('[data-slot]');
        if (!slot || slot.children.length < 2 || reduceMotion) {
            return;
        }
        const last = slot.children.length - 1;
        let index = 0;
        setInterval(() => {
            if (document.hidden) {
                return;
            }
            index += 1;
            slot.style.transition = '';
            slot.style.transform = `translateY(${(-index / slot.children.length) * 100}%)`;
            if (index === last) {
                setTimeout(() => {
                    slot.style.transition = 'none';
                    slot.style.transform = 'none';
                    index = 0;
                }, 850);
            }
        }, 2400);
    }

    /** Picture drifts with the scroll; the labels on it follow the pointer. */
    function setUpHero() {
        const visual = document.querySelector('[data-hero-visual]');
        const photo = document.querySelector('[data-hero-photo]');
        if (!visual || !photo) {
            return;
        }
        onScroll.push(() => photo.style.setProperty('--py', `${Math.max(scrollY * -0.08, visual.offsetHeight * -0.12)}px`));
        if (reduceMotion || !matchMedia('(pointer: fine)').matches) {
            return;
        }
        const chips = all('[data-depth]', visual);
        document.querySelector('.ed-hero').addEventListener('pointermove', (event) => {
            const x = event.clientX / innerWidth - 0.5;
            const y = event.clientY / innerHeight - 0.5;
            chips.forEach((chip) => {
                chip.style.setProperty('--cx', `${x * chip.dataset.depth}px`);
                chip.style.setProperty('--cy', `${y * chip.dataset.depth}px`);
            });
        });
    }

    /** Splits the statement into words that darken between 85% and 35% of the screen height. */
    function setUpStatement() {
        const statement = document.querySelector('[data-statement]');
        if (!statement || reduceMotion) {
            return;
        }
        const words = [];
        Array.from(statement.childNodes).forEach((node) => {
            const pieces = document.createDocumentFragment();
            node.textContent.split(/(\s+)/).forEach((part) => {
                if (!part.trim()) {
                    pieces.append(part);
                    return;
                }
                const word = document.createElement('span');
                word.className = node.nodeName === 'MARK' ? 'w hl' : 'w';
                word.textContent = part;
                words.push(word);
                pieces.append(word);
            });
            node.replaceWith(pieces);
        });
        onScroll.push(() => {
            const box = statement.getBoundingClientRect();
            const progress = clamp((innerHeight * 0.85 - box.top) / (box.height + innerHeight * 0.5));
            const lit = Math.floor(progress * words.length * 1.05);
            words.forEach((word, index) => word.classList.toggle('on', index < lit));
        });
    }

    /** Tabs with arrow keys. data-advance moves on by itself until someone picks a tab. */
    function setUpTabs(list) {
        const tabs = all('[role="tab"]', list);
        const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
        const delay = reduceMotion ? 0 : Number(list.dataset.advance || 0);
        let timer = 0;

        const show = (index) => {
            list.dataset.active = index;
            tabs.forEach((tab, position) => {
                tab.setAttribute('aria-selected', String(position === index));
                tab.tabIndex = position === index ? 0 : -1;
            });
            panels.forEach((panel, position) => panel.classList.toggle('is-active', position === index));
        };
        const stop = () => {
            clearInterval(timer);
            timer = 0;
            list.classList.remove('is-advancing');
        };
        const choose = (index) => {
            observer?.disconnect();
            stop();
            show(index);
        };
        const observer = delay && 'IntersectionObserver' in window ? new IntersectionObserver(([entry]) => {
            stop();
            if (entry.isIntersecting) {
                list.classList.add('is-advancing');
                timer = setInterval(() => show((Number(list.dataset.active) + 1) % tabs.length), delay);
            }
        }, { threshold: 0.4 }) : null;

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => choose(index));
            tab.addEventListener('keydown', (event) => {
                const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[event.key];
                if (step) {
                    event.preventDefault();
                    const next = (index + step + tabs.length) % tabs.length;
                    choose(next);
                    tabs[next].focus();
                }
            });
        });
        show(0);
        observer?.observe(list);
    }

    /** A process card shrinks a little while the next one covers it. */
    function setUpStack() {
        const cards = all('[data-stack-card]');
        onScroll.push(() => cards.slice(0, -1).forEach((card, index) => {
            const box = card.getBoundingClientRect();
            const overlap = clamp((box.bottom - cards[index + 1].getBoundingClientRect().top) / box.height);
            card.style.setProperty('--s', String(1 - overlap * 0.06));
        }));
    }

    /** Parcels that travel the routes while the map is on screen. */
    function setUpMap() {
        const holder = document.querySelector('[data-map]');
        const group = holder?.querySelector('[data-routes]');
        if (!group || reduceMotion || !('IntersectionObserver' in window)) {
            return { start() {} };
        }
        const routes = all('path', group).map((path) => {
            const parcel = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            parcel.setAttribute('r', '3.2');
            parcel.setAttribute('class', 'ed-map__parcel');
            parcel.setAttribute('opacity', '0');
            group.append(parcel);
            return { path, parcel, length: path.getTotalLength() };
        });
        let startedAt = 0;
        let visible = false;
        let running = false;
        const move = (now) => {
            if (!visible) {
                running = false;
                return;
            }
            routes.forEach(({ path, parcel, length }, index) => {
                const elapsed = now - startedAt - 2400 - index * 180;
                if (elapsed < 0) {
                    return;
                }
                const progress = (elapsed / (3200 + index * 260)) % 1;
                const point = path.getPointAtLength(progress * length);
                parcel.setAttribute('cx', point.x);
                parcel.setAttribute('cy', point.y);
                parcel.setAttribute('opacity', String(Math.sin(progress * Math.PI)));
            });
            requestAnimationFrame(move);
        };
        const run = () => {
            if (startedAt && visible && !running) {
                running = true;
                requestAnimationFrame(move);
            }
        };
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            run();
        }).observe(holder);

        return {
            start() {
                startedAt = performance.now();
                run();
            },
        };
    }

    /** Sports rail: pinned and moved by the page scroll where there is room, otherwise a normal swipe. */
    function setUpRail() {
        const rail = document.querySelector('[data-rail]');
        const track = rail?.querySelector('[data-rail-track]');
        const bar = rail?.querySelector('[data-rail-progress]');
        if (!rail || !track || !bar) {
            return;
        }
        const sticky = track.parentElement;
        const roomy = matchMedia('(min-width: 992px) and (min-height: 640px)');
        const headerHeight = () => document.querySelector('.sbc-navbar')?.offsetHeight ?? 0;
        let travel = 0;

        const paint = (progress) => { bar.style.transform = `scaleX(${progress})`; };
        const swipe = () => {
            const distance = track.scrollWidth - track.clientWidth;
            paint(distance > 1 ? track.scrollLeft / distance : 1);
        };
        const measure = () => {
            const width = document.documentElement.clientWidth;
            rail.classList.toggle('is-pinned', roomy.matches && !reduceMotion);
            rail.style.height = '';
            track.style.transform = '';
            travel = 0;
            if (rail.classList.contains('is-pinned')) {
                rail.style.setProperty('--rail-pad', `${Math.max(40, (width - 1200) / 2)}px`);
                travel = Math.max(0, track.offsetWidth - width);
                // One pixel down the page is one pixel along the rail.
                rail.style.height = `${sticky.offsetHeight + travel}px`;
            } else {
                swipe();
            }
        };
        const follow = () => {
            if (!rail.classList.contains('is-pinned')) {
                return;
            }
            const progress = travel ? clamp((headerHeight() - rail.getBoundingClientRect().top) / travel) : 1;
            track.style.transform = `translateX(${-progress * travel}px)`;
            paint(progress);
        };

        track.addEventListener('scroll', () => rail.classList.contains('is-pinned') || swipe(), { passive: true });
        // With the keyboard, scroll the page to the place where the focused card is in view.
        track.addEventListener('focusin', (event) => {
            if (!rail.classList.contains('is-pinned')) {
                return;
            }
            sticky.scrollLeft = 0;
            const card = event.target.closest('.ed-rail-card');
            if (card?.matches(':focus-visible')) {
                const offset = clamp(card.offsetLeft - track.firstElementChild.offsetLeft, 0, travel);
                scrollTo({ top: scrollY + rail.getBoundingClientRect().top - headerHeight() + offset, behavior: 'instant' });
            }
        });
        addEventListener('resize', measure);
        document.fonts?.ready.then(() => { measure(); follow(); });
        measure();
        onScroll.push(follow);
    }

    /** Picture behind the last call to action zooms out as it arrives. */
    function setUpCta() {
        const cta = document.querySelector('[data-cta]');
        const picture = cta?.querySelector('img');
        if (picture) {
            onScroll.push(() => {
                const progress = clamp(1 - cta.getBoundingClientRect().top / innerHeight);
                picture.style.setProperty('--z', String(1.25 - progress * 0.25));
            });
        }
    }

    function setUpFaq() {
        const items = all('[data-faq] > *');
        const set = (item, open) => {
            item.classList.toggle('is-open', open);
            item.querySelector('button').setAttribute('aria-expanded', String(open));
        };
        items.forEach((item) => item.querySelector('button').addEventListener('click', () => {
            const open = !item.classList.contains('is-open');
            items.forEach((other) => set(other, false));
            set(item, open);
        }));
    }

    /** Fades sections in, counts the live numbers up once and starts the map. */
    function setUpReveal() {
        const targets = all('[data-reveal]');
        if (!('IntersectionObserver' in window)) {
            targets.forEach((target) => target.classList.add('is-in'));
            return;
        }
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            observer.unobserve(entry.target);
            entry.target.classList.add('is-in');
            if (!reduceMotion) {
                all('[data-count]', entry.target).forEach(countUp);
            }
            if (entry.target.hasAttribute('data-map')) {
                map.start();
            }
        }), { threshold: 0.15 });
        targets.forEach((target) => observer.observe(target));
    }

    function countUp(node) {
        const target = Number(node.dataset.count);
        const finalText = node.textContent;
        const startedAt = performance.now();
        const step = (now) => {
            const progress = clamp((now - startedAt) / 1400);
            node.textContent = progress < 1 ? Math.round(target * (1 - (1 - progress) ** 4)).toLocaleString('en-US') : finalText;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    }
});
