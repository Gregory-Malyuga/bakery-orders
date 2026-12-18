@extends('bakery.layout')
@php
    $people = in_array($tab, ['accounts', 'employees'], true);
    $employee = $tab === 'employees';
    [$title, $intro, $add] = match ($tab) {
        'stores' => ['Магазины', 'Точки поставки, оплата и скидки', 'Добавить магазин'],
        'products' => ['Товары', 'Ассортимент пекарни и новинки', 'Добавить товар'],
        'prices' => ['Цены', 'Персональные цены и ассортимент магазина', null],
        'accounts' => ['Клиенты', 'Аккаунты магазинов и доступ к заказам', 'Добавить клиента'],
        'employees' => ['Сотрудники', 'Доступ к выпуску и заготовкам', 'Добавить сотрудника'],
        'settings' => ['Настройки', 'Режим работы пекарни', null],
    };
    $baseQuery = ['tab' => $tab];
    if ($tab === 'prices' && $selectedStore) {
        $baseQuery['store'] = $selectedStore;
    }
    $packaging = ['mixed' => 'Пакеты по 3 и 5', 'single' => 'По одной штуке', 'pair' => 'По две штуки'];
@endphp
@section('title', $title)
@section('content')
<section class="directory">
    <header class="directory-head">
        <div>
            <h1>{{ $title }} @if($tab !== 'settings')<span>{{ $resultCount }}</span>@endif</h1>
            <p>{{ $intro }}</p>
        </div>
        @if($add)
            <button type="button" class="button primary" data-editor="new-entry">
                <span aria-hidden="true">＋</span> {{ $add }}
            </button>
            @include('bakery.directory-editor', ['entry' => null, 'editor' => 'new-entry'])
        @endif
    </header>
    @if($tab === 'settings')
        <div class="panel data-panel cutoff-panel">
            <h2>Приём заказов</h2>
            <p>После указанного времени приём и отмена заказов закрываются. Изменение действует сразу.</p>
            <form method="post" action="{{ route('bakery.save-settings') }}" class="form-grid">
                @csrf
                <label>Последний заказ, МСК
                    <input type="time" name="order_cutoff" value="{{ old('order_cutoff', $orderCutoff) }}" required>
                </label>
                <button class="button primary">Сохранить</button>
            </form>
        </div>
    @elseif($tab === 'prices' && !$selectedStore)
        <p>Сначала <a href="{{ route('bakery.catalog') }}">добавьте магазин</a>.</p>
    @else
        @include('bakery.directory-filters')
        <div class="directory-list">
            @if(!$resultCount)
                <div class="empty-list">
                    <h2>Нет записей</h2>
                    @if($search !== '' || $filters->filter || $filters->status)
                        <a href="{{ route('bakery.catalog', $baseQuery) }}">Сбросить фильтры</a>
                    @elseif($add)
                        <button class="button secondary" data-editor="new-entry">{{ $add }}</button>
                    @endif
                </div>
            @elseif($tab === 'prices')
                @include('bakery.directory-prices')
            @else
                @include('bakery.directory-rows')
            @endif
        </div>
        @include('bakery.pagination', [
            'url' => route('bakery.catalog'),
            'query' => $baseQuery + array_filter([
                'search' => $search, 'status' => $filters->status,
                'filter' => $filters->filter, 'sort' => $filters->sort,
            ], fn ($value) => $value !== ''),
        ])
    @endif
</section>
@if($add)
    <script src="/directory.js?v={{ filemtime(public_path('directory.js')) }}"></script>
@endif
@endsection
