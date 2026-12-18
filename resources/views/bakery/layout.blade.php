<!doctype html>
<html lang="ru" class="app-html">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Пекарня') · Заказы</title>
    <link rel="stylesheet" href="/bakery.css?v={{ filemtime(public_path('bakery.css')) }}">
    @if(auth()->user()?->role->value === 'admin')
        <link rel="stylesheet" href="/directory.css?v={{ filemtime(public_path('directory.css')) }}">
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
        ✳ Пекарня <span>заказы</span>
    </a>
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
