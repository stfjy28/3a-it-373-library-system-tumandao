<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital@0;1&family=Dancing+Script:wght@600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/coquette.css') }}">
</head>

<body>
    <nav class="container">
        <ul>
            <li><strong>Library System</strong></li>
        </ul>
        <ul>
    <li><a href="{{ route('books.index') }}">Books</a></li>
    @auth
        @if(auth()->user()->isAdmin())
            <li><a href="{{ route('borrowings.index') }}">History</a></li>
        @endif
         @endauth
        </ul>
        @auth
            <span>Signed in as {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth

    </nav>
    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @yield('content')
    </main>

</body>

</html>
