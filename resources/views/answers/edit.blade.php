@extends('welcome')
@section('content')
    <h1>Edit Answer</h1>
    <form method="POST" action="{{ route('answers.update', $answer) }}">
        @csrf
        @method('PUT')
        <label>Question:</label>
        <select name="question_id" required>
            @foreach($questions as $question)
                <option value="{{ $question->id }}" @if($answer->question_id == $question->id) selected @endif>{{ $question->text ?? 'Question #' . $question->id }}</option>
            @endforeach
        </select>
        <label>Text:</label>
        <input type="text" name="text" value="{{ $answer->text }}" required>
        <label>Is Correct:</label>
        <input type="checkbox" name="is_correct" value="1" @if($answer->is_correct) checked @endif>
        <button type="submit">Update</button>
    </form>
@endsection
