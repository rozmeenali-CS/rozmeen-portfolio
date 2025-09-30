<?php

namespace App\Http\Controllers;
use App\Models\Gig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class GigController extends Controller
{
	public function create()
{
    return view('admin.add-gig');
}

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'required|url',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imagePath = $request->file('image')->store('uploads/gigs', 'public');

    Gig::create([
        'title' => $request->title,
        'link' => $request->link,
        'image' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'Gig added successfully!');
}
public function index()
{
    $gigs = Gig::latest()->get();
    return view('admin.view-gigs', compact('gigs'));
}

public function destroy($id)
{
    $gig = Gig::findOrFail($id);

    if ($gig->image && \Storage::disk('public')->exists($gig->image)) {
        \Storage::disk('public')->delete($gig->image);
    }

    $gig->delete();

    return redirect()->back()->with('success', 'Gig deleted successfully!');
}

public function deleteAll()
{
    $gigs = Gig::all();

    foreach ($gigs as $gig) {
        if ($gig->image && \Storage::disk('public')->exists($gig->image)) {
            \Storage::disk('public')->delete($gig->image);
        }
        $gig->delete();
    }

    return redirect()->back()->with('success', 'All gigs deleted successfully!');
}
public function edit($id)
{
    $gig = Gig::findOrFail($id);
    return view('admin.edit-gig', compact('gig'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'required|url',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $gig = Gig::findOrFail($id);

    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($gig->image && \Storage::disk('public')->exists($gig->image)) {
            \Storage::disk('public')->delete($gig->image);
        }

        $imagePath = $request->file('image')->store('uploads/gigs', 'public');
        $gig->image = $imagePath;
    }

    $gig->title = $request->title;
    $gig->link = $request->link;
    $gig->save();

    return redirect()->route('gigs.index')->with('success', 'Gig updated successfully!');
} 

// Home page par 3 latest gigs show karna
public function latestGigs()
{
    $gigs = \App\Models\Gig::latest()->take(3)->get();
    return view('home', compact('gigs'));
}

// All gigs page ke liye
public function allGigs()
{
    $gigs = \App\Models\Gig::latest()->paginate(9);
    return view('gigs.all', compact('gigs'));
}


}
