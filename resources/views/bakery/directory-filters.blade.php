@php
    [$placeholder, $options] = match ($tab) {
        'accounts' => ['Имя, почта, магазин или адрес', [
            'linked' => 'С магазинами', 'unlinked' => 'Без магазинов', 'shared' => 'Несколько магазинов',
        ]],
        'employees' => ['Имя или почта', []],
        'stores' => ['Название или адрес', ['cash' => 'Наличные', 'cashless' => 'Безналичные']],
        'products' => ['Название товара', ['new' => 'Новинки', 'regular' => 'Без отметки']],
        'prices' => ['Название товара', [
            'available' => 'Поставляется', 'excluded' => 'Поставка отключена', 'unpriced' => 'Нет цены',
        ]],
    };
@endphp
<form class="directory-filters" method="get" action="{{ route('bakery.catalog') }}">
    <input type="hidden" name="tab" value="{{ $tab }}">
    @if($tab === 'prices')
        <label class="price-store">Магазин
            <select name="store" onchange="this.form.requestSubmit()">
                @foreach($stores as $store)
                    <option value="{{ $store->id }}" @selected($selectedStore === $store->id)>
                        {{ $store->name }}@if($store->name !== $store->address) — {{ $store->address }}@endif
                    </option>
                @endforeach
            </select>
        </label>
        <p class="muted small">Цены до скидки. Изменения общего прайса затронут все его магазины.
            Поставка настраивается отдельно. Пустой минимум означает общий минимум товара.</p>
    @endif
    <label class="directory-search">
        <svg viewBox="0 0 24 24" width="19" height="19" stroke="currentColor" fill="none" stroke-width="2"
             aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
        <input type="search" name="search" maxlength="255" value="{{ $search }}"
               aria-label="Поиск" placeholder="{{ $placeholder }}">
    </label>
    <select name="status" aria-label="Статус">
        <option value="">Все статусы</option>
        <option value="active" @selected($filters->status === 'active')>Активные</option>
        <option value="inactive" @selected($filters->status === 'inactive')>Неактивные</option>
    </select>
    @if($options)
        <select name="filter" aria-label="Фильтр по разделу">
            <option value="">{{ match ($tab) {
                'accounts' => 'Все привязки', 'stores' => 'Любая оплата',
                'products' => 'Все товары', 'prices' => 'Весь ассортимент',
            } }}</option>
            @foreach($options as $key => $label)
                <option value="{{ $key }}" @selected($filters->filter === $key)>{{ $label }}</option>
            @endforeach
        </select>
    @endif
    <select name="sort" aria-label="Сортировка">
        <option value="">По умолчанию</option>
        <option value="name" @selected($filters->sort === 'name')>От А до Я</option>
        <option value="reverse" @selected($filters->sort === 'reverse')>От Я до А</option>
        @if($people)<option value="email" @selected($filters->sort === 'email')>По почте</option>@endif
    </select>
    <button class="button secondary">Найти</button>
    @if($search !== '' || $filters->filter || $filters->status || $filters->sort)
        <a href="{{ route('bakery.catalog', $baseQuery) }}">Сбросить</a>
    @endif
</form>
