(() => {
    const track = document.getElementById('fresh-track');
    const controls = document.querySelector('.fresh-controls');
    const [prev, next] = controls.querySelectorAll('button');
    const descriptions = track.querySelectorAll('.fresh-copy p');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    function update() {
        const last = track.scrollWidth - track.clientWidth;
        controls.hidden = last < 2;
        prev.disabled = track.scrollLeft < 1;
        next.disabled = track.scrollLeft >= last - 1;
    }
    function measure() {
        update();
        for (const text of descriptions) {
            const button = text.nextElementSibling;
            button.hidden = !text.classList.contains('expanded') && text.scrollHeight <= text.clientHeight + 1;
        }
    }
    function move(step) {
        if (track.children.length < 2) return;
        const width = track.children[1].offsetLeft - track.children[0].offsetLeft;
        track.scrollBy({left: step * width, behavior: motion.matches ? 'instant' : 'smooth'});
    }
    prev.onclick = () => move(-1);
    next.onclick = () => move(1);
    track.addEventListener('scroll', update, {passive: true});
    for (const text of descriptions) {
        const button = text.nextElementSibling;
        button.onclick = () => {
            const open = text.classList.toggle('expanded');
            text.scrollTop = 0;
            button.setAttribute('aria-expanded', String(open));
            button.textContent = open ? 'Свернуть' : 'Подробнее';
        };
    }
    track.classList.add('enhanced');
    measure();
    new ResizeObserver(measure).observe(track);
})();
