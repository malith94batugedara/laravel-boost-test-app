<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $questions = \App\Models\Question::with('test')->get();
        return view('questions.index', compact('questions'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $tests = \App\Models\Test::all();
        return view('questions.create', compact('tests'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(\App\Http\Requests\StoreQuestionRequest $request)
    {
        $question = \App\Models\Question::create($request->validated());
        return redirect()->route('questions.show', $question);
    }

    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        $question = \App\Models\Question::with('answers')->findOrFail($id);
        return view('questions.show', compact('question'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $id)
    {
        $question = \App\Models\Question::findOrFail($id);
        $tests = \App\Models\Test::all();
        return view('questions.edit', compact('question', 'tests'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(\App\Http\Requests\StoreQuestionRequest $request, string $id)
    {
        $question = \App\Models\Question::findOrFail($id);
        $question->update($request->validated());
        return redirect()->route('questions.show', $question);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $question = \App\Models\Question::findOrFail($id);
        $question->delete();
        return redirect()->route('questions.index');
    }
}
