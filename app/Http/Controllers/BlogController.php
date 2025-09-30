<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;


class BlogController extends Controller
{
    public function create()
    {
        return view('admin.add-blog');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:4096',
        ]);

        // File Handling
        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('image1')) {
            $data['image1'] = $request->file('image1')->store('uploads/blogs', 'public');
        }

        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('uploads/blogs', 'public');
        }

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('uploads/blogs', 'public');
        }

        // Save Blog
        Blog::create($data);

        return redirect()->back()->with('success', 'Blog added successfully!');
    }



public function destroy($id)
{
    $blog = Blog::findOrFail($id);

    // Delete images and file from storage
    if ($blog->image1 && file_exists(public_path('storage/' . $blog->image1))) {
        unlink(public_path('storage/' . $blog->image1));
    }
    if ($blog->image2 && file_exists(public_path('storage/' . $blog->image2))) {
        unlink(public_path('storage/' . $blog->image2));
    }
    if ($blog->file && file_exists(public_path('storage/' . $blog->file))) {
        unlink(public_path('storage/' . $blog->file));
    }

    $blog->delete();

    return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
}



public function deleteAll()
{
    $blogs = Blog::all();

    foreach ($blogs as $blog) {
        if ($blog->image1 && file_exists(public_path('storage/' . $blog->image1))) {
            unlink(public_path('storage/' . $blog->image1));
        }
        if ($blog->image2 && file_exists(public_path('storage/' . $blog->image2))) {
            unlink(public_path('storage/' . $blog->image2));
        }
        if ($blog->file && file_exists(public_path('storage/' . $blog->file))) {
            unlink(public_path('storage/' . $blog->file));
        }
        $blog->delete();
    }

    return redirect()->route('blogs.index')->with('success', 'All blogs deleted successfully!');
}



public function edit($id)
{
    $blog = Blog::findOrFail($id);
    return view('admin.edit-blog', compact('blog'));
}




public function update(Request $request, $id)
{
    $blog = Blog::findOrFail($id);

    // Validate
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required',
        'image1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:4096',
        'image2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max 4096',
        'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:4096',
    ]);

    $data = [
        'title' => $request->title,
        'description' => $request->description,
    ];

    // Replace Image1
    if ($request->hasFile('image1')) {
        if ($blog->image1 && file_exists(public_path('storage/' . $blog->image1))) {
            unlink(public_path('storage/' . $blog->image1));
        }
        $data['image1'] = $request->file('image1')->store('uploads/blogs', 'public');
    }

    // Replace Image2
    if ($request->hasFile('image2')) {
        if ($blog->image2 && file_exists(public_path('storage/' . $blog->image2))) {
            unlink(public_path('storage/' . $blog->image2));
        }
        $data['image2'] = $request->file('image2')->store('uploads/blogs', 'public');
    }

    // Replace File
    if ($request->hasFile('file')) {
        if ($blog->file && file_exists(public_path('storage/' . $blog->file))) {
            unlink(public_path('storage/' . $blog->file));
        }
        $data['file'] = $request->file('file')->store('uploads/blogs', 'public');
    }

    $blog->update($data);

    return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
}


public function index()
{
    $blogs = Blog::latest()->get();
    return view('admin.view-blogs', compact('blogs'));
}



public function latestBlog()
{
    $blog = Blog::latest()->first(); // Sirf 1 latest blog
    return view('home', compact('blog'));
}

public function allBlogs()
{
    $blogs = Blog::latest()->paginate(9); // 9 blogs per page
    return view('blogs.all', compact('blogs'));
}
public function show($title)
{
    $blog = Blog::where('title', $title)->firstOrFail();
    return view('blogs.detail', compact('blog'));
}
}

