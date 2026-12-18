@php
    $editing = $entry !== null;
    $action = $people ? 'bakery.save-account' : ($tab === 'stores' ? 'bakery.save-store' : 'bakery.save-product');
    $form = $people && $editing ? 'account-'.$entry['id'] : 'form-'.$editor;
    $restore = $errors->any() && old('editor') === $editor;
    $field = fn ($key, $default) => $restore ? old($key, $default) : $default;
    $enabled = $editing ? ($people ? $entry['status'] === 'verify' : $entry->is_active) : true;
@endphp
<dialog class="entry-editor" id="{{ $editor }}" aria-labelledby="heading-{{ $editor }}"
        @if($restore) data-reopen @endif>
    <div class="editor-heading">
        <h2 id="heading-{{ $editor }}">{{ $editing ? $entry['name'] : $add }}</h2>
        <button type="button" data-close aria-label="Закрыть">×</button>
    </div>
    @if($restore)<p class="notice error">{{ $errors->first() }}</p>@endif
    <form method="post" id="{{ $form }}" action="{{ route($action) }}" class="editor-fields">
        @csrf
        <input type="hidden" name="editor" value="{{ $editor }}">
        @if($editing)<input type="hidden" name="id" value="{{ $entry['id'] }}">@endif
        <label class="wide-field">{{ $people ? 'Имя' : 'Название' }}
            <input name="name" value="{{ $field('name', $entry['name'] ?? '') }}" maxlength="255" required>
        </label>
        @if($people)
            @include('bakery.directory-access')
        @elseif($tab === 'stores')
            <label class="wide-field">Адрес
                <input name="address" value="{{ $field('address', $entry?->address) }}" required maxlength="255">
            </label>
            <label>Оплата
                <select name="is_cashless">
                    <option value="0">Наличные</option>
                    <option value="1" @selected($field('is_cashless', $entry?->is_cashless))>Безналичные</option>
                </select>
            </label>
            <label>Скидка, %
                <input type="number" name="discount_percent" min="0" max="100" step="1" placeholder="Без скидки"
                   value="{{ $field('discount_percent', $entry?->discount_enabled ? $entry->discount_percent : '') }}">
            </label>
        @else
            <label>Порядок
                <input type="number" name="sort_order" min="0"
                       value="{{ $field('sort_order', $entry?->sort_order ?? 0) }}"
                       required>
            </label>
            <label>Минимум, шт.
                <input type="number" name="minimum_quantity" min="1" max="100000" required
                       value="{{ $field('minimum_quantity', $entry?->minimum_quantity ?? 3) }}">
            </label>
            <label>Фасовка
                <select name="packaging_mode">
                    @foreach($packaging as $key => $label)
                        <option value="{{ $key }}"
                                @selected($field('packaging_mode', $entry?->packaging_mode) === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Статус
            <select name="is_active">
                <option value="1">Активен</option>
                <option value="0" @selected(!$field('is_active', $enabled))>Отключён</option>
            </select>
        </label>
        @if($tab === 'products')
            <p class="muted small wide-field">Фасовка действует вместе с минимумом.
                Для пакетов по 3 и 5 нельзя заказать 1, 2, 4 и 7 штук. Для пар нужно чётное количество изделий.</p>
        @endif
    </form>
    <footer>
        <button type="button" class="button secondary" data-close>Отмена</button>
        <button class="button primary" form="{{ $form }}">{{ $editing ? 'Сохранить' : 'Создать' }}</button>
    </footer>
</dialog>
