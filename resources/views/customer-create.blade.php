@extends('layouts.app')

@section('title', 'New customer')

@section('content')
    <h1>New customer</h1>

    <form method="POST" action="/customers">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">

        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Save</button>
    </form>
@endsection
