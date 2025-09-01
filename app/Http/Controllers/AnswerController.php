<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function index()
    {
        $answers = \App\Models\Answer::with('question')->get();
        return view('answers.index', compact('answers'));
    }

    public function create()
    {
        $questions = \App\Models\Question::all();
        return view('answers.create', compact('questions'));
    }

    public function store(\App\Http\Requests\StoreAnswerRequest $request)
    {
        $answer = \App\Models\Answer::create($request->validated());
        return redirect()->route('answers.show', $answer);
    }

    public function show(string $id)
    {
        $answer = \App\Models\Answer::findOrFail($id);
        return view('answers.show', compact('answer'));
    }

    public function edit(string $id)
    {
        $answer = \App\Models\Answer::findOrFail($id);
        $questions = \App\Models\Question::all();
        return view('answers.edit', compact('answer', 'questions'));
    }

    public function update(\App\Http\Requests\StoreAnswerRequest $request, string $id)
    {
        $answer = \App\Models\Answer::findOrFail($id);
        $answer->update($request->validated());
        return redirect()->route('answers.show', $answer);
    }

    public function destroy(string $id)
    {
        $answer = \App\Models\Answer::findOrFail($id);
        $answer->delete();
        return redirect()->route('answers.index');
    }
}
