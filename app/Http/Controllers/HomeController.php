<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Blog;
use App\Models\Gig;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
{
    $latestGigs = Gig::latest()->take(3)->get();
    $projects = Project::latest()->take(3)->get();
    $blog = Blog::latest()->first(); // add this line
    $courses = Course::latest()->take(3)->get();
	
    return view('home', compact('latestGigs', 'projects', 'blog', 'courses'));
}
}
