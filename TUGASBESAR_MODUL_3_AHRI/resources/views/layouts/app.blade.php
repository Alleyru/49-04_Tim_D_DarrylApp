<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Inventaris Gudang')</title>
    <link rel="stylesheet" href="{{ asset('css/proyekpaw.css') }}">
</head>
<body>
    <header>
        <h1>Sistem Informasi Inventaris Gudang</h1>
        <nav>
            <a href="{{ route('kendaraan.index') }}">Dashboard</a>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="post" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <main>
        @if (session('success'))
            <p class="pesan-sukses">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <ul class="pesan-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>