@extends('layouts.app')

@section('title', 'Edit ' . $customer->name)

@section('content')
    <h1>Edit customer</h1>

    <form method="POST" action="/customers/{{ $customer->id }}">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $customer->name) }}">

        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Update</button>
    </form>
@endsection