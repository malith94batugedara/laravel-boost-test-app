<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $tests = \App\Models\Test::withCount('questions')->get();
        return view('tests.index', compact('tests'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        return view('tests.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(\App\Http\Requests\StoreTestRequest $request)
    {
        $test = \App\Models\Test::create($request->validated());
        return redirect()->route('tests.show', $test);
    }

    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        $test = \App\Models\Test::with('questions.answers')->findOrFail($id);
        return view('tests.show', compact('test'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $id)
    {
        $test = \App\Models\Test::findOrFail($id);
        return view('tests.edit', compact('test'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(\App\Http\Requests\StoreTestRequest $request, string $id)
    {
        $test = \App\Models\Test::findOrFail($id);
        $test->update($request->validated());
        return redirect()->route('tests.show', $test);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $test = \App\Models\Test::findOrFail($id);
        $test->delete();
        return redirect()->route('tests.index');
    }
}
