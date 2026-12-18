(() => {
    const menu = document.getElementById('admin-menu');
    const toggle = document.querySelector('.menu-toggle');
    const shade = document.querySelector('.menu-shade');
    const mobile = matchMedia('(max-width: 900px)');
    let compact = false;
    try { compact = localStorage.getItem('bakery.compact') === '1'; } catch {}
    function show(open = false) {
        const drawer = mobile.matches && open;
        const expanded = mobile.matches ? drawer : !compact;
        document.body.classList.toggle('compact-menu', !mobile.matches && compact);
        document.body.classList.toggle('open-menu', drawer);
        menu.inert = mobile.matches && !open;
        document.querySelector('main').inert = drawer;
        shade.hidden = !drawer;
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.title = expanded ? 'Свернуть меню' : 'Развернуть меню';
        const current = menu.querySelector('[aria-current]');
        if (drawer) (current || menu.querySelector('a')).focus();
        if (!menu.inert) current?.scrollIntoView({block: 'nearest'});
    }
    toggle.hidden = false;
    document.body.classList.add('menu-ready');
    toggle.onclick = () => {
        if (!mobile.matches) {
            compact = !compact;
            try { localStorage.setItem('bakery.compact', compact ? '1' : '0'); } catch {}
        }
        show(shade.hidden);
    };
    shade.onclick = () => { show(); toggle.focus(); };
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !shade.hidden) { show(); toggle.focus(); }
    });
    mobile.addEventListener('change', () => show());
    show();
})();
