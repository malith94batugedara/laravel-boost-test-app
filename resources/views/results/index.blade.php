@extends('welcome')
@section('content')
    <h1>Test Results</h1>
    <a href="{{ route('results.create') }}">Submit Test Result</a>
    <ul>
        @foreach($results as $result)
            <li>
                <a href="{{ route('results.show', $result) }}">Test: {{ $result->test->name ?? $result->test_id }} | User: {{ $result->user->name ?? $result->user_id }} | Grade: {{ $result->grade }}%</a>
            </li>
        @endforeach
    </ul>
@endsection
