@extends('welcome')
@section('content')
    <h1>Edit Test</h1>
    <form method="POST" action="{{ route('tests.update', $test) }}">
        @csrf
        @method('PUT')
        <label>Name:</label>
        <input type="text" name="name" value="{{ $test->name }}" required>
        <button type="submit">Update</button>
    </form>
@endsection
