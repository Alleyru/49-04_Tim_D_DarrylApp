<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/proyekpaw.css') }}">
</head>
<body>
    <main>
        <h2>Login</h2>
        @if ($errors->any())
            <p class="pesan-error">{{ $errors->first() }}</p>
        @endif
        <form method="post" action="{{ url('/login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>