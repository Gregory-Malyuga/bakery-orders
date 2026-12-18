@php
    $initialRole = $employee ? 'baker' : 'user';
    $assigned = (array) $field('stores', $restore ? [] : ($entry['store_ids'] ?? []));
@endphp
<label class="wide-field">Почта
    <input type="email" name="email" value="{{ $field('email', $entry['email'] ?? '') }}" required>
</label>
<label>{{ $editing ? 'Новый пароль' : 'Пароль' }}
    <input type="password" name="password" minlength="10" autocomplete="new-password" @required(!$editing)
           placeholder="{{ $editing ? 'Без изменения' : 'От 10 символов' }}">
</label>
@if($editing)
    <label>Роль
        <select name="role" data-initial="{{ $initialRole }}">
            <option value="user">Клиент</option>
            <option value="baker" @selected($field('role', $initialRole) === 'baker')>Старший пекарь</option>
        </select>
    </label>
    <p class="role-warning wide-field" hidden>
        {{ $employee ? 'После сохранения назначьте магазины в разделе «Клиенты».'
            : 'Все магазины будут отвязаны. Сотрудник получит доступ к выпуску и заготовкам.' }}
    </p>
@else
    <input type="hidden" name="role" value="{{ $initialRole }}">
    <p class="editor-role">{{ $employee ? 'Старший пекарь' : 'Клиент' }}</p>
@endif
@if(!$employee)
    <fieldset class="wide-field store-links">
        <legend>{{ $editing ? 'Изменить привязку' : 'Свободные магазины' }}</legend>
        <p>Можно оставить без магазинов. Общий прайс берётся из первого выбранного магазина в списке.</p>
        <input type="search" placeholder="Найти магазин" aria-label="Найти магазин для привязки">
        <div>
            @foreach($stores as $choice)
                @continue(isset($storeOwners[$choice->id]) && $storeOwners[$choice->id] !== ($entry['id'] ?? null))
                @php($checked = in_array($choice->id, $assigned))
                <label>
                    <input
                        type="checkbox" name="stores[]" value="{{ $choice->id }}" @checked($checked)>
                    {{ $choice->name }} @if($choice->address !== $choice->name) — {{ $choice->address }} @endif
                </label>
            @endforeach
            <p data-no-stores>Нет подходящих магазинов</p>
        </div>
    </fieldset>
@endif
