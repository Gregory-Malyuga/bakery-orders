(() => {
    for (const trigger of document.querySelectorAll('[data-editor]')) {
        trigger.addEventListener('click', () => document.getElementById(trigger.dataset.editor).showModal());
    }
    for (const dialog of document.querySelectorAll('.entry-editor')) {
        const form = dialog.querySelector('form');
        const role = form.querySelector('select[name=role]');
        const choices = form.querySelector('.store-links');
        const search = choices?.querySelector('[type=search]');
        function update() {
            if (role) {
                form.querySelector('.role-warning').hidden = role.value === role.dataset.initial;
            }
            if (!choices) return;
            choices.hidden = choices.disabled = role?.value === 'baker';
            const term = search.value.trim().toLocaleLowerCase('ru');
            let visible = 0;
            for (const label of choices.querySelectorAll('label')) {
                label.hidden = !label.textContent.toLocaleLowerCase('ru').includes(term);
                if (!label.hidden) visible++;
            }
            choices.querySelector('[data-no-stores]').hidden = visible > 0;
        }
        role?.addEventListener('change', update);
        search?.addEventListener('input', update);
        search?.addEventListener('keydown', event => {
            if (event.key === 'Enter') event.preventDefault();
        });
        dialog.querySelectorAll('[data-close]').forEach(button => button.onclick = () => dialog.close());
        dialog.addEventListener('close', () => { form.reset(); update(); });
        update();
        if (dialog.hasAttribute('data-reopen')) dialog.showModal();
    }
})();
