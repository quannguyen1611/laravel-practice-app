@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <h1>Customers</h1>

	<a href="/customers/create">+ Add customer</a>

	<form method="GET" action="/customers">
		<input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name">
		<button type="submit">Search</button>
	</form>

    @foreach ($customers as $customer)
        <h2><a href="/customers/{{ $customer->id }}">{{ $customer->name }}</a></h2>
        <ul>
            @forelse ($customer->devices as $device)
                <li>{{ $device->mac_address }} ({{ $device->status }})</li>
            @empty
                <li>No devices.</li>
            @endforelse
        </ul>
    @endforeach
	
	{{ $customers->links() }}
@endsection
