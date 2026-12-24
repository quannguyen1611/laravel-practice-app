<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Practice App')</title>
</head>
<body>
    <nav>
        <a href="/hello">Hello</a> |
        <a href="/devices">Devices</a>
		<a href="/customers">Customers</a>
    </nav>
    <hr>

    @yield('content')

    <hr>
    <footer>Quan's practice app</footer>
</body>
</html>