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
		@auth
			| Logged in as {{ auth()->user()->name }}
			<form method="POST" action="/logout" style="display: inline;">
				@csrf
				<button type="submit">Log out</button>
			</form>
		@else
			| <a href="/login">Log in</a>
		@endauth
    </nav>
    <hr>

	@if (session('error'))
		<p style="color: red;">{{ session('error') }}</p>
	@endif

	@if (session('success'))
		<p style="color: green;">{{ session('success') }}</p>
	@endif

    @yield('content')

    <hr>
    <footer>Quan's practice app</footer>
</body>
</html>