@extends('welcome')
@section('content')
    <h1>Edit Question</h1>
    <form method="POST" action="{{ route('questions.update', $question) }}">
        @csrf
        @method('PUT')
        <label>Test:</label>
        <select name="test_id" required>
            @foreach($tests as $test)
                <option value="{{ $test->id }}" @if($question->test_id == $test->id) selected @endif>{{ $test->name ?? 'Test #' . $test->id }}</option>
            @endforeach
        </select>
        <label>Text:</label>
        <input type="text" name="text" value="{{ $question->text }}" required>
        <button type="submit">Update</button>
    </form>
@endsection
