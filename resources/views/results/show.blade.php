@extends('welcome')
@section('content')
    <h1>Test Result</h1>
    <p>Test: {{ $result->test->name ?? $result->test_id }}</p>
    <p>User: {{ $result->user->name ?? $result->user_id }}</p>
    <p>Grade: {{ $result->grade }}%</p>
    <form method="POST" action="{{ route('results.destroy', $result) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Result</button>
    </form>
@endsection
