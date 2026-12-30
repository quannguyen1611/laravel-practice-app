@extends('layouts.app')

@section('title', $customer->name)

@section('content')
    <h1>{{ $customer->name }}</h1>
    <p>Customer ID: {{ $customer->id }}</p>
	<a href="/customers/{{ $customer->id }}/edit">Edit</a>
	<form method="POST" action="/customers/{{ $customer->id }}/report">
		@csrf
		<button type="submit">Generate report</button>
		
	</form>

	@can('delete-customer')
		<form method="POST" action="/customers/{{ $customer->id }}"
			onsubmit="return confirm('Delete this customer?');">
			@csrf
			@method('DELETE')
			<button type="submit">Delete</button>
		</form>
	@endcan

    <h2>Devices</h2>
    <ul>
        @forelse ($customer->devices as $device)
            <li>{{ $device->mac_address }} ({{ $device->status }})</li>
        @empty
            <li>No devices.</li>
        @endforelse
    </ul>

    <a href="/customers">← Back to all customers</a>
@endsection