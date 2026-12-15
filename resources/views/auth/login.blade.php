<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div>
            <label for="login">Email, phone number or username</label>
            <input type="text" name="login" id="login" value="{{ old('login') }}" required>
            @error('login')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember Me</label>
        </div>

        {{-- <a href="">Forget password?</a> --}}

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account? <a href="{{ route('register') }}">Register</a>
    </p>
</body>
</html>
