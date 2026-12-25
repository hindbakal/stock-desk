<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Stock Desk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('dashboard') }}"><span class="logo">SD</span> Stock Desk</a>
    <nav>
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>{{ __('Dashboard') }}</a>
        <a href="{{ route('products.index') }}" @class(['active' => request()->routeIs('products.*')])>{{ __('Products') }}</a>
        <a href="{{ route('suppliers.index') }}" @class(['active' => request()->routeIs('suppliers.*')])>{{ __('Suppliers') }}</a>
    </nav>
    <form method="post" action="{{ route('locale', app()->getLocale() === 'fr' ? 'en' : 'fr') }}" class="lang">
        @csrf
        <button type="submit" aria-label="{{ __('Switch language') }}">{{ app()->getLocale() === 'fr' ? 'English' : 'Français' }}</button>
    </form>
</header>
<main class="container">
    @if (session('status'))
        <p class="flash" role="status">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
<footer class="footer">Stock Desk · Laravel {{ app()->version() }} · <a href="https://github.com/hindbakal/stock-desk">GitHub</a></footer>
</body>
</html>
