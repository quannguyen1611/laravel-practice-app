@extends('layouts.app')

@section('title', 'Devices')

@section('content')
    <h1>Devices</h1>
    <ul>
        @forelse ($devices as $device)
            <li>
				{{ $device->mac_address }}
				@if ($device->status === 'offline')
					<strong style="color: red;">OFFLINE</strong>
				@else
					(active)
				@endif
			</li>
        @empty
            <li>No devices yet.</li>
        @endforelse
    </ul>
@endsection