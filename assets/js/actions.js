document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target.closest('[data-confirm], [data-print], [data-window-close]') : null;
    if (!target) {
        return;
    }

    if (target.dataset.confirm && !window.confirm(target.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if (target.hasAttribute('data-print')) {
        window.print();
    }

    if (target.hasAttribute('data-window-close')) {
        window.close();
    }
});

if (document.body.hasAttribute('data-auto-print')) {
    window.addEventListener('load', () => window.print(), { once: true });
}
