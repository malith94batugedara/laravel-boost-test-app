@extends('welcome')
@section('content')
    <h1>{{ $answer->text ?? 'Answer #' . $answer->id }}</h1>
    <p>Question: {{ $answer->question->text ?? $answer->question_id }}</p>
    <p>Is Correct: {{ $answer->is_correct ? 'Yes' : 'No' }}</p>
    <a href="{{ route('answers.edit', $answer) }}">Edit Answer</a>
@endsection
