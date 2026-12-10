<?php

namespace App\Http\Controllers;

use App\Models\ZooJob;
use Illuminate\Http\Request;

class ZooJobController extends Controller
{
    // Display all available jobs
    public function index()
    {
        $jobs = ZooJob::all();

        return view('jobs.index', compact('jobs'));
    }

    // Display one job
    public function show($id)
    {
        $job = ZooJob::findOrFail($id);

        return view('jobs.show', compact('job'));
    }

    // Display the form for creating a job
    public function create()
    {
        return view('jobs.create');
    }

    // Save a new job
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'salary' => 'nullable|numeric',
            'location' => 'required|string|max:255',
            'job_type' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        ZooJob::create($validated);

        return redirect()->route('jobs.index');
    }

    // Display the form for editing a job
    public function edit($id)
    {
        $job = ZooJob::findOrFail($id);

        return view('jobs.edit', compact('job'));
    }

    // Update an existing job
    public function update(Request $request, $id)
    {
        $job = ZooJob::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'salary' => 'nullable|numeric',
            'location' => 'required|string|max:255',
            'job_type' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $job->update($validated);

        return redirect()->route('jobs.index');
    }

    // Delete a job
    public function destroy($id)
    {
        $job = ZooJob::findOrFail($id);

        $job->delete();

        return redirect()->route('jobs.index');
    }
}
