@extends('welcome')
@section('content')
    <h1>Answers</h1>
    <a href="{{ route('answers.create') }}">Create Answer</a>
    <ul>
        @foreach($answers as $answer)
            <li>
                <a href="{{ route('answers.show', $answer) }}">{{ $answer->text ?? 'Answer #' . $answer->id }}</a> (Question: {{ $answer->question->text ?? $answer->question_id }})
            </li>
        @endforeach
    </ul>
@endsection
