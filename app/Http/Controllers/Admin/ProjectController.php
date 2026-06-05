<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display all projects
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store new project
     */
    public function store(Request $request)
{
   

    $project = new Project();
    $project->title = $request->title;
    $project->description = $request->description;
    $project->tech_stack = $request->tech_stack;
    $project->outcome = $request->outcome;

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        
        // Sahi Path: public/uploads/projects
        $destinationPath = public_path('uploads/projects');

        // Agar folder nahi hai to create karein
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $filename);
        $project->image = 'uploads/projects/' . $filename;
    }

    $project->save();

    return redirect()->route('admin.projects.index')
        ->with('success', 'Project created successfully');
}

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update project
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image',
            'tech_stack' => 'nullable|string',
            'outcome' => 'nullable|string',
        ]);

        $project->title = $request->title;
        $project->description = $request->description;
        $project->tech_stack = $request->tech_stack;
        $project->outcome = $request->outcome;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/projects'), $filename);
            $project->image = 'uploads/projects/' . $filename;
        }

        $project->save();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully');
    }

    /**
     * Delete project
     */
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully');
    }
}