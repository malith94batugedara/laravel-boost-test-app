@extends('welcome')
@section('content')
    <h1>Tests</h1>
    <a href="{{ route('tests.create') }}">Create Test</a>
    <ul>
        @foreach($tests as $test)
            <li>
                <a href="{{ route('tests.show', $test) }}">{{ $test->name ?? 'Test #' . $test->id }}</a> ({{ $test->questions_count }} questions)
            </li>
        @endforeach
    </ul>
@endsection
