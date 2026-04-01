<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $submissions = Submission::orderBy('created_at','desc')->get();
        return view('submissions.index', compact('submissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('submissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'music_name' => 'required|string|max:255',
            'assignment_title' => 'nullable|string|max:255',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        Submission::create($request->only(['music_name', 'assignment_title', 'status']));

        return redirect()->route('submissions.index')->with('success', 'Submission saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Submission $submission)
    {
        return view('submissions.show', compact('submission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Submission $submission)
    {
        return view('submissions.edit', compact('submission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Submission $submission)
    {
        $request->validate([
            'music_name' => 'required|string|max:255',
            'assignment_title' => 'nullable|string|max:255',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $submission->update($request->only(['music_name', 'assignment_title', 'status']));

        return redirect()->route('submissions.index')->with('success', 'Submission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Submission $submission)
    {
        $submission->delete();
        return redirect()->route('submissions.index')->with('success', 'Submission removed successfully.');
    }
}
