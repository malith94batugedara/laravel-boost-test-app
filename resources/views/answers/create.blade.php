@extends('welcome')
@section('content')
    <h1>Create Answer</h1>
    <form method="POST" action="{{ route('answers.store') }}">
        @csrf
        <label>Question:</label>
        <select name="question_id" required>
            @foreach($questions as $question)
                <option value="{{ $question->id }}">{{ $question->text ?? 'Question #' . $question->id }}</option>
            @endforeach
        </select>
        <label>Text:</label>
        <input type="text" name="text" required>
        <label>Is Correct:</label>
        <input type="checkbox" name="is_correct" value="1">
        <button type="submit">Create</button>
    </form>
@endsection
