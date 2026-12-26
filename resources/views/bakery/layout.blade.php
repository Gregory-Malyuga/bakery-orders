<!doctype html>
<html lang="ru" class="app-html">
<head>
    @php
        $monthDay = now('Europe/Moscow')->format('md');
        $newYear = ($monthDay >= '1201' || $monthDay <= '0114') && auth()->user()?->role->value !== 'baker';
    @endphp
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Пекарня') · Заказы</title>
    <link rel="stylesheet" href="/bakery.css?v={{ filemtime(public_path('bakery.css')) }}">
    @if(auth()->user()?->role->value === 'admin')
        <link rel="stylesheet" href="/directory.css?v={{ filemtime(public_path('directory.css')) }}">
    @endif
    @if($newYear)
        <link rel="stylesheet" media="screen"
              href="/new-year/theme.css?v={{ filemtime(public_path('new-year/theme.css')) }}">
    @endif
</head>
<body class="app-page @auth @if(auth()->user()->role->value === 'admin') admin-page @endif @endauth">
<header class="topbar"><div class="wrap topbar-inner">
    @if(auth()->user()?->role->value === 'admin')
        <button type="button" class="menu-toggle" aria-controls="admin-menu" aria-expanded="true"
                aria-label="Меню" hidden>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M3 5h18M3 12h18M3 19h18"/>
            </svg>
        </button>
    @endif
    <a class="brand" href="{{ route(auth()->user()?->role->homeRoute() ?? 'bakery.login') }}">
        {{ $newYear ? '' : '✳ ' }}Пекарня <span>заказы</span>
    </a>
    @if($newYear)
        <div class="garland" aria-hidden="true"></div>
        <span class="holiday-wish no-print">С Новым годом!</span>
    @endif
    @auth
        <form method="post" action="{{ route('bakery.logout') }}">
            @csrf
            <button class="link-button">Выйти</button>
        </form>
    @endauth
</div></header>
@auth
    @if(auth()->user()->role->value === 'admin')
        @include('bakery.admin-navigation')
    @endif
@endauth
<main class="wrap">
    @if(session()->has('bakery.impersonating_admin_id'))
        <div class="notice impersonation-notice"><strong>Режим пользователя: {{ auth()->user()->name }} ({{ auth()->user()->email }})</strong><form method="post" action="{{ route('bakery.impersonation-stop') }}">@csrf<button class="button secondary">Вернуться в админку</button></form></div>
    @endif
    @if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="notice error"><strong>Проверьте данные:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body></html>
