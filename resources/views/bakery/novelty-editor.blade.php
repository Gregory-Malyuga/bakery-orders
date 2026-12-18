<details class="panel data-panel" id="novelty" @if($errors->hasAny(['photo','description','published'])) open @endif>
    <summary>Новинка · {{ $item->is_new ? 'показывается в ассортименте' : 'не опубликована' }}</summary>
    <form method="post" action="{{ route('bakery.save-novelty', $item->id) }}" enctype="multipart/form-data">
        @csrf
        <label>Показывать в новинках
            <select name="published">
                <option value="0">Нет</option>
                <option value="1" @selected(old('published', $item->is_new))>Да</option>
            </select>
        </label>
        <p class="muted small">После снятия с публикации описание и фото сохранятся.</p>
        <label>Описание
            <textarea name="description" rows="5"
                maxlength="10000">{{ old('description', $item->new_description) }}</textarea>
        </label>
        <label>Фото · JPEG, PNG или WebP до 10 МБ и 20 Мп
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        </label>
        <img id="photo-preview" alt="Фото изделия"
             @if($item->has_photo) src="{{ route('bakery.product-photo', $item->id) }}" @else hidden @endif>
        @if($item->has_photo)
            <label><input type="checkbox" name="remove" value="1"> Удалить фото</label>
        @endif
        <button class="button primary">Сохранить новинку</button>
    </form>
</details>
<script>
(() => {
    const section = document.getElementById('novelty');
    if (location.hash === '#novelty') section.open = true;
    const input = document.getElementById('photo');
    const remove = section.querySelector('[name=remove]');
    const preview = document.getElementById('photo-preview');
    const saved = preview.getAttribute('src');
    let url;
    function refresh() {
        if (url) URL.revokeObjectURL(url);
        const file = input.files[0];
        input.setCustomValidity(file && file.size > 10485760 ? 'Выберите фото до 10 МБ.' : '');
        url = file && input.validity.valid ? URL.createObjectURL(file) : null;
        preview.hidden = remove?.checked || !(url || saved);
        if (!preview.hidden) preview.src = url || saved;
    }
    input.onchange = () => {
        if (remove) remove.checked = false;
        refresh();
        input.reportValidity();
    };
    if (remove) remove.onchange = () => {
        input.value = '';
        refresh();
    };
})();
</script>
