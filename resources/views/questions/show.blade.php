@extends('welcome')
@section('content')
    <h1>{{ $question->text ?? 'Question #' . $question->id }}</h1>
    <h2>Answers</h2>
    <ul>
        @foreach($question->answers as $answer)
            <li>{{ $answer->text ?? 'Answer #' . $answer->id }}</li>
        @endforeach
    </ul>
    <a href="{{ route('questions.edit', $question) }}">Edit Question</a>
@endsection
