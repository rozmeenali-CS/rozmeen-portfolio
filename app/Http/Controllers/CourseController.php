<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Show the Add Course form
    public function create()
    {
        return view('admin.add-course');
    }

    // Store course data
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'file1' => 'required|file|mimes:zip,rar,pdf,ppt,doc,xls|max:5120',
            'file2' => 'nullable|file|mimes:zip,rar,pdf,ppt,doc,xls|max:5120',
            'link' => 'nullable|url',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('uploads/courses/images', 'public')
            : null;

        $file1Path = $request->file('file1')->store('uploads/courses/files', 'public');

        $file2Path = $request->hasFile('file2')
            ? $request->file('file2')->store('uploads/courses/files', 'public')
            : null;

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'file1' => $file1Path,
            'file2' => $file2Path,
            'link' => $request->link,
        ]);

        return redirect()->back()->with('success', 'Course added successfully!');
    }

    // Show all courses
    public function index()
    {
        $courses = Course::latest()->get();
        return view('admin.view-courses', compact('courses'));
    }

    // Delete single course
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        if ($course->file1) {
            Storage::disk('public')->delete($course->file1);
        }
        if ($course->file2) {
            Storage::disk('public')->delete($course->file2);
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }

    // Delete all courses
    public function deleteAll()
    {
        $courses = Course::all();

        foreach ($courses as $course) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            if ($course->file1) {
                Storage::disk('public')->delete($course->file1);
            }
            if ($course->file2) {
                Storage::disk('public')->delete($course->file2);
            }
            $course->delete();
        }

        return redirect()->route('courses.index')->with('success', 'All courses deleted successfully!');
    }
	
	public function latestCourse()
{
    $course = Course::latest()->first(); // Sirf 1 latest blog
    return view('home', compact('course'));
}

public function allCourses()
{
    $courses = Course::latest()->paginate(9);
    return view('courses.all', compact('courses'));
}

public function show($title)
{
    $course = Course::where('title', $title)->firstOrFail();
    return view('courses.detail', compact('course'));
}

}
