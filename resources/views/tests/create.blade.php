@extends('welcome')
@section('content')
    <h1>Create Test</h1>
    <form method="POST" action="{{ route('tests.store') }}">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" required>
        <button type="submit">Create</button>
    </form>
@endsection
