<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | @endif Library System</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <nav class="container" aria-label="Main">
            <ul>
                <li><a class="brand" href="{{ route('home') }}">Library System</a></li>
            </ul>
            <ul>
                <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a></li>
                <li><a href="{{ route('books.index') }}" @if (request()->routeIs('books.*')) aria-current="page" @endif>Books</a></li>
                @auth
                    <li><a href="{{ route('loans.index') }}" @if (request()->routeIs('loans.*')) aria-current="page" @endif>My loans</a></li>
                    @if (auth()->user()->isAdmin())
                        <li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a></li>
                    @endif
                @endauth
            </ul>
            <ul>
                @auth
                    <li class="nav-user">{{ auth()->user()->name }}</li>
                    <li>
                        <form class="inline" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-small outline secondary">Sign out</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Sign in</a></li>
                    <li><a href="{{ route('register') }}" role="button" class="btn-small">Register</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main id="main" class="container">
        @if (session('success'))
            <div role="status" class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="alert alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>
