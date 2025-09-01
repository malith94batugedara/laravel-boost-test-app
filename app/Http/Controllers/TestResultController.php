<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestResultController extends Controller
{
    public function index()
    {
        $results = \App\Models\TestResult::with(['test', 'user'])->get();
        return view('results.index', compact('results'));
    }

    public function show(string $id)
    {
        $result = \App\Models\TestResult::with(['test', 'user'])->findOrFail($id);
        return view('results.show', compact('result'));
    }

    public function create()
    {
        $tests = \App\Models\Test::all();
        $users = \App\Models\User::all();
        return view('results.create', compact('tests', 'users'));
    }

    public function store(\App\Http\Requests\StoreTestResultRequest $request)
    {
        $data = $request->validated();
        $test = \App\Models\Test::with('questions.answers')->findOrFail($data['test_id']);
        $userAnswers = $data['answers'] ?? [];
        $correct = 0;
        $total = $test->questions->count();
        foreach ($test->questions as $question) {
            $correctAnswer = $question->answers->where('is_correct', true)->first();
            if (isset($userAnswers[$question->id]) && $correctAnswer && $userAnswers[$question->id] == $correctAnswer->id) {
                $correct++;
            }
        }
        $grade = $total > 0 ? round(($correct / $total) * 100) : 0;
        $result = \App\Models\TestResult::create([
            'test_id' => $test->id,
            'user_id' => $data['user_id'],
            'grade' => $grade,
        ]);
        return redirect()->route('results.show', $result);
    }

    public function destroy(string $id)
    {
        $result = \App\Models\TestResult::findOrFail($id);
        $result->delete();
        return redirect()->route('results.index');
    }
}
