/* SBC blog article page: reading progress, table of contents, copy link. */
(function () {
    'use strict';

    const content = document.querySelector('[data-blog-content]');

    // Reading progress bar along the top of the page.
    const bar = document.querySelector('[data-blog-progress]');
    if (bar && content) {
        let ticking = false;
        const update = () => {
            const rect = content.getBoundingClientRect();
            const total = rect.height - window.innerHeight * 0.6;
            const progress = total > 0 ? Math.min(1, Math.max(0, -rect.top / total)) : 1;
            bar.style.transform = 'scaleX(' + progress + ')';
            ticking = false;
        };
        window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
        window.addEventListener('resize', update);
        update();
    }

    // "In this article" list built from the article's H2/H3 headings.
    const toc = document.querySelector('[data-blog-toc]');
    const list = document.querySelector('[data-blog-toc-list]');
    if (toc && list && content) {
        const headings = Array.from(content.querySelectorAll('h2, h3'));
        if (headings.length >= 2) {
            const used = new Set();
            const links = headings.map((heading) => {
                let id = heading.id || heading.textContent.trim().toLowerCase().replace(/[^a-z0-9ऀ-ॿ]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 60) || 'section';
                let unique = id; let n = 2;
                while (used.has(unique) || (document.getElementById(unique) && document.getElementById(unique) !== heading)) { unique = id + '-' + n++; }
                used.add(unique);
                heading.id = unique;

                const li = document.createElement('li');
                if (heading.tagName === 'H3') li.className = 'is-sub';
                const a = document.createElement('a');
                a.href = '#' + unique;
                a.textContent = heading.textContent.trim();
                li.appendChild(a);
                list.appendChild(li);
                return a;
            });
            toc.hidden = false;

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        links.forEach((link) => link.classList.toggle('active', link.hash === '#' + entry.target.id));
                    });
                }, { rootMargin: '-15% 0px -70% 0px' });
                headings.forEach((heading) => observer.observe(heading));
            }
        }
    }

    // Copy the article link.
    document.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            const label = button.querySelector('span');
            try {
                await navigator.clipboard.writeText(button.dataset.copyLink);
                button.classList.add('is-copied');
                if (label) label.textContent = 'Copied!';
            } catch (e) {
                window.prompt('Copy this link:', button.dataset.copyLink);
                return;
            }
            setTimeout(() => {
                button.classList.remove('is-copied');
                if (label) label.textContent = 'Copy link';
            }, 2000);
        });
    });
})();
