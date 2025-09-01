@extends('welcome')
@section('content')
    <h1>Submit Test Result</h1>
    <form method="POST" action="{{ route('results.store') }}">
        @csrf
        <label>User:</label>
        <select name="user_id" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name ?? 'User #' . $user->id }}</option>
            @endforeach
        </select>
        <label>Test:</label>
        <select name="test_id" required id="test-select">
            @foreach($tests as $test)
                <option value="{{ $test->id }}">{{ $test->name ?? 'Test #' . $test->id }}</option>
            @endforeach
        </select>
        <div id="questions-container">
            <!-- Questions and answers will be loaded here via JS or server-side -->
        </div>
        <button type="submit">Submit</button>
    </form>
@endsection
