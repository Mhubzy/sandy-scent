<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to Sandy Luxe Scent</h1>
    <p>Hello {{ auth()->user()->first_name }}! This is the admin dashboard</p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @else
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route ('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
