@extends('welcome')
@section('content')
    <h1>Create Question</h1>
    <form method="POST" action="{{ route('questions.store') }}">
        @csrf
        <label>Test:</label>
        <select name="test_id" required>
            @foreach($tests as $test)
                <option value="{{ $test->id }}">{{ $test->name ?? 'Test #' . $test->id }}</option>
            @endforeach
        </select>
        <label>Text:</label>
        <input type="text" name="text" required>
        <button type="submit">Create</button>
    </form>
@endsection
