@extends('welcome')
@section('content')
    <h1>{{ $test->name ?? 'Test #' . $test->id }}</h1>
    <h2>Questions</h2>
    <ul>
        @foreach($test->questions as $question)
            <li>{{ $question->text ?? 'Question #' . $question->id }}
                <ul>
                    @foreach($question->answers as $answer)
                        <li>{{ $answer->text ?? 'Answer #' . $answer->id }}</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('tests.edit', $test) }}">Edit Test</a>
@endsection
