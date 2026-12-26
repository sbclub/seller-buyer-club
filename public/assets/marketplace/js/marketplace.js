document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('.sbc-navbar');
    if (navbar) {
        const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 20);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 700,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60,
        });
    }

    setUpMenu();
    setUpPriceRange();
    setUpReturnForm();

    const receipt = document.querySelector('[data-receipt]');
    if (receipt) {
        receipt.focus({ preventScroll: true });
        receipt.scrollIntoView({ block: 'center' });
    }
});

/** Small-screen menu: close with the button, Escape, a link, or by leaving it with Tab. */
function setUpMenu() {
    const panel = document.getElementById('sbcNav');
    const toggle = document.querySelector('.sbc-menu-toggle');
    if (!panel || !toggle || typeof bootstrap === 'undefined') {
        return;
    }

    const isOpen = () => panel.classList.contains('show');
    const close = () => bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false }).hide();

    panel.addEventListener('show.bs.collapse', (event) => {
        if (event.target === panel) {
            toggle.setAttribute('aria-label', 'Close menu');
            document.body.classList.add('sbc-menu-open');
        }
    });
    panel.addEventListener('shown.bs.collapse', (event) => {
        if (event.target === panel) {
            panel.querySelector('a')?.focus();
        }
    });
    panel.addEventListener('hide.bs.collapse', (event) => {
        if (event.target === panel) {
            toggle.setAttribute('aria-label', 'Open menu');
            document.body.classList.remove('sbc-menu-open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            close();
            toggle.focus();
        }
    });
    panel.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (link && link.getAttribute('href') !== '#' && isOpen()) {
            close();
        }
    });
    document.addEventListener('focusin', (event) => {
        if (isOpen() && !event.target.closest('.sbc-navbar')) {
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1200px)').addEventListener('change', (query) => {
        if (query.matches && isOpen()) {
            close();
        }
    });
}

/** Stops a minimum above the maximum before the page is reloaded. */
function setUpPriceRange() {
    document.querySelectorAll('[data-price-range]').forEach((form) => {
        const min = form.elements.min_price;
        const max = form.elements.max_price;
        const message = form.querySelector('#price-error');
        const check = () => {
            const wrong = min.value !== '' && max.value !== '' && Number(min.value) > Number(max.value);
            message.textContent = wrong ? 'The maximum price must be the same as or higher than the minimum price.' : '';
            [min, max].forEach((input) => input.classList.toggle('is-invalid', wrong));
            return !wrong;
        };
        min.addEventListener('input', check);
        max.addEventListener('input', check);
        form.addEventListener('submit', (event) => {
            if (!check()) {
                event.preventDefault();
                max.focus();
            }
        });
    });
}

/** Return form: shows the reporting deadline and checks the files before they are sent. */
function setUpReturnForm() {
    const form = document.querySelector('[data-return-form]');
    if (!form) {
        return;
    }

    const hours = Number(form.dataset.windowHours);
    const delivered = form.elements.delivered_at;
    const deadline = form.querySelector('[data-return-deadline]');
    const showDeadline = () => {
        if (!delivered.value) {
            return;
        }
        // Both times are India time, so they can be compared without the visitor's own time zone.
        const end = new Date(new Date(`${delivered.value}Z`).getTime() + hours * 3600000);
        const late = new Date(`${delivered.dataset.now}Z`) > end;
        const text = end.toLocaleString('en-IN', { timeZone: 'UTC', dateStyle: 'medium', timeStyle: 'short' });
        deadline.textContent = late
            ? `The ${hours}-hour deadline was ${text}. You can still send the form; SBC may reject a late report.`
            : `In time. The ${hours}-hour deadline is ${text}.`;
        deadline.classList.toggle('text-danger', late);
    };
    delivered.addEventListener('input', showDeadline);
    showDeadline();

    const files = form.elements['evidence[]'];
    const status = form.querySelector('[data-evidence-status]');
    const checkFiles = () => {
        const chosen = Array.from(files.files);
        const { maxFiles, maxKb, totalKb } = files.dataset;
        const label = (kb) => `${Math.round((kb / 1024) * 10) / 10} MB`;
        const big = chosen.find((file) => file.size > maxKb * 1024);
        const allowed = files.accept.split(',');
        const wrongType = chosen.find((file) => !allowed.some((extension) => file.name.toLowerCase().endsWith(extension)));
        let problem = '';
        if (chosen.length > Number(maxFiles)) {
            problem = `Choose no more than ${maxFiles} files.`;
        } else if (wrongType) {
            problem = `“${wrongType.name}” is not a JPG, PNG, WEBP or PDF file.`;
        } else if (big) {
            problem = `“${big.name}” is larger than ${label(maxKb)}.`;
        } else if (totalKb && chosen.reduce((sum, file) => sum + file.size, 0) > totalKb * 1024) {
            problem = `The files are larger than ${label(totalKb)} together. Send some of them by email.`;
        }
        status.textContent = problem;
        files.classList.toggle('is-invalid', problem !== '');
        return problem === '';
    };
    files.addEventListener('change', checkFiles);
    form.addEventListener('submit', (event) => {
        if (!checkFiles()) {
            event.preventDefault();
            files.focus();
        }
    });
}
