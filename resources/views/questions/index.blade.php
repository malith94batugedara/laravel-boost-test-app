@extends('welcome')
@section('content')
    <h1>Questions</h1>
    <a href="{{ route('questions.create') }}">Create Question</a>
    <ul>
        @foreach($questions as $question)
            <li>
                <a href="{{ route('questions.show', $question) }}">{{ $question->text ?? 'Question #' . $question->id }}</a> (Test: {{ $question->test->name ?? $question->test_id }})
            </li>
        @endforeach
    </ul>
@endsection
