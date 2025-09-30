<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function create()
{
    return view('admin.add-project');
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'tool_usage' => 'required|string|max:255',
        'description' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'link' => 'nullable|url',
        'file' => 'nullable|mimes:zip,pdf,doc,docx,ppt,pptx|max:4096',
    ]);

    $data = $request->only(['title', 'tool_usage', 'description', 'link']);

    // Save image
    $data['image'] = $request->file('image')->store('uploads/projects', 'public');

    // Save file (optional)
    if ($request->hasFile('file')) {
        $data['file'] = $request->file('file')->store('uploads/projects', 'public');
    }

    Project::create($data);

    return redirect()->back()->with('success', 'Project added successfully!');
}
public function index()
{
    $projects = Project::latest()->get();
    return view('admin.view-projects', compact('projects'));
}

public function destroy($id)
{
    $project = Project::findOrFail($id);
    if ($project->image) Storage::disk('public')->delete($project->image);
    if ($project->file) Storage::disk('public')->delete($project->file);
    $project->delete();
    return redirect()->back()->with('success', 'Project deleted successfully!');
}

public function deleteAll()
{
    $projects = Project::all();
    foreach ($projects as $project) {
        if ($project->image) Storage::disk('public')->delete($project->image);
        if ($project->file) Storage::disk('public')->delete($project->file);
        $project->delete();
    }
    return redirect()->back()->with('success', 'All projects deleted successfully!');
}
public function edit($id)
{
    $project = Project::findOrFail($id);
    return view('admin.edit-project', compact('project'));
}

public function update(Request $request, $id)
{
    $project = Project::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'tool_usage' => 'required|string|max:255',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'link' => 'nullable|url',
        'file' => 'nullable|mimes:zip,pdf,doc,docx,ppt,pptx|max:4096',
    ]);

    $data = $request->only(['title', 'tool_usage', 'description', 'link']);

    if ($request->hasFile('image')) {
        Storage::disk('public')->delete($project->image);
        $data['image'] = $request->file('image')->store('uploads/projects', 'public');
    }

    if ($request->hasFile('file')) {
        if ($project->file) Storage::disk('public')->delete($project->file);
        $data['file'] = $request->file('file')->store('uploads/projects', 'public');
    }

    $project->update($data);

    return redirect()->back()->with('success', 'Project updated successfully!');
}




// Home page: show 3 projects
public function latestProjects() {
    $projects = Project::latest()->take(3)->get();
    return view('home', compact('projects'));
}

// All Projects
public function allProjects() {
    $projects = Project::latest()->paginate(9);
    return view('projects.all', compact('projects'));
}

// Single Project Detail
public function show($title) {
    $project = Project::where('title', $title)->firstOrFail();
    return view('projects.detail', compact('project'));
}

}
