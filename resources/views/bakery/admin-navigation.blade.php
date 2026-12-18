@php
    $candidate = $date ?? request()->query('date');
    $dateQuery = is_string($candidate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $candidate)
        ? ['date' => $candidate] : [];
    $groups = [
        'Заказы' => [
            'orders' => ['Заказы', 'M5 4h14v17H5z M9 2h6v4H9z M9 11h6M9 15h4'],
            'groups' => ['Группы точек', 'M3 4h7v7H3z M14 4h7v7h-7z M3 15h7v6H3z M14 15h7v6h-7z'],
            'delivery-routes' => ['Маршрутные листы', 'M3 5h11v12H3z M14 9h4l3 4v4h-7 M6 18v2h2v-2 M16 18v2h2v-2'],
            'closed-dates' => ['Нерабочие даты', 'M3 5h18v16H3z M7 3v4m10-4v4M3 10h18m-11 4 4 4m0-4-4 4'],
        ],
        'Производство' => [
            'production' => ['Выпуск', 'M5 13a5 5 0 0 1 4-9q3-3 6 0a5 5 0 0 1 4 9v8H5z M5 17h14'],
            'prep' => ['Заготовки', 'M2 11h20q-1 10-10 10T2 11z M12 11l7-9 M6 7l1-2m4 2V4'],
            'packaging' => ['Фасовка', 'M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7 5l9 5v4'],
            'labels' => ['Наклейки', 'M3 3h10l9 9-10 10-9-9z M8 7a1 1 0 1 0 .1 0'],
            'recipes' => ['Рецептуры', 'M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14'],
            'ingredients' => ['Ингредиенты', 'M4 20 17 7 M6 18Q0 5 21 3q0 20-15 15z'],
            'stock' => ['Склад', 'M2 21V8l10-6 10 6v13z M6 21V10h12v11 M6 14h12 M6 18h12'],
        ],
        'Управление' => [
            'stores' => ['Магазины', 'M4 11v10h16V11 M2 10l2-7h16l2 7q-2 4-5 0-5 4-10 0-3 4-5 0 M9 21v-6h6v6'],
            'products' => ['Товары', 'M3 8h18l-2 13H5z M8 10V7a4 4 0 0 1 8 0v3'],
            'prices' => ['Цены', 'M8 21V4h6a5 5 0 1 1 0 10H5 M5 17h10'],
            'accounts' => ['Клиенты', 'M3 21v-2a7 6 0 0 1 14 0v2 M6 7a4 4 0 1 0 8 0 4 4 0 1 0-8 0 M18 5q6 4 0 7l3 5'],
            'employees' => ['Сотрудники',
                'M4 5h16v16H4z M10 3h4v4h-4z M10 12a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M8 18q4-6 8 0'],
        ],
        'Отчётность' => [
            'report' => ['Отчёты', 'M5 3h10l4 4v14H5z M14 3v5h5 M9 12h6m-6 4h6'],
            'analytics' => ['Аналитика', 'M3 3v18h18 M8 16v-5m5 5V6m5 10V9'],
        ],
        '' => ['settings' => ['Настройки', 'M3 7h6m4 0h8M3 17h10m4 0h4 M9 5h4v4H9z M13 15h4v4h-4z']],
    ];
    $catalog = [...array_keys($groups['Управление']), 'settings'];
    $dashboard = ['orders', 'production', 'prep', 'packaging', 'labels'];
@endphp
<nav class="admin-nav" id="admin-menu" aria-label="Разделы пекарни">
    <div class="admin-nav-inner">
        @foreach($groups as $section => $entries)
            <div class="{{ $section ? 'menu-group' : 'menu-settings' }}">
                @if($section)<p class="menu-caption">{{ $section }}</p>@endif
                @foreach($entries as $key => [$title, $path])
                    @php
                        if (in_array($key, $dashboard, true)) {
                            $url = route('bakery.admin', $dateQuery + ['tab' => $key]);
                            $current = request()->routeIs('bakery.admin*') && ($tab ?? 'orders') === $key;
                        } elseif (in_array($key, $catalog, true)) {
                            $url = route('bakery.catalog', ['tab' => $key]);
                            $current = (request()->routeIs('bakery.catalog') && ($tab ?? 'stores') === $key)
                                || ($key === 'products' && request()->routeIs('bakery.product'));
                        } else {
                            $url = route('bakery.'.$key);
                            $current = request()->routeIs($key === 'delivery-routes'
                                ? 'bakery.delivery-*' : 'bakery.'.$key);
                        }
                    @endphp
                    <a href="{{ $url }}" title="{{ $title }}" aria-label="{{ $title }}"
                       @if($current) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor"
                             stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $path }}"/>
                        </svg>
                        <span>{{ $title }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</nav>
<div class="menu-shade" hidden></div>
<script defer src="/admin-menu.js?v={{ filemtime(public_path('admin-menu.js')) }}"></script>
