<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GigController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;


Route::get('/', [HomeController::class, 'index'])->name('home');
#Route::get('/', function () {
    //return view('home');//})->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/admin/add-blog', [BlogController::class, 'create'])->name('blogs.create');
Route::post('/admin/add-blog', [BlogController::class, 'store'])->name('blogs.store');


// Sirf login hone ke baad admin dashboard dikhai dega
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});



Route::get('/admin/view-blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/admin/edit-blog/{id}', [BlogController::class, 'edit'])->name('blogs.edit');
Route::delete('/admin/delete-blog/{id}', [BlogController::class, 'destroy'])->name('blogs.destroy');
Route::post('/admin/delete-all-blogs', [BlogController::class, 'deleteAll'])->name('blogs.deleteAll');
Route::put('/admin/update-blog/{id}', [BlogController::class, 'update'])->name('blogs.update');

Route::get('/admin/add-project', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/admin/add-project', [ProjectController::class, 'store'])->name('projects.store');

Route::get('/admin/view-projects', [ProjectController::class, 'index'])->name('projects.index');
Route::delete('/admin/delete-project/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
Route::post('/admin/delete-all-projects', [ProjectController::class, 'deleteAll'])->name('projects.deleteAll');

Route::get('/admin/edit-project/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
Route::put('/admin/update-project/{id}', [ProjectController::class, 'update'])->name('projects.update');

Route::get('/admin/add-gig', [GigController::class, 'create'])->name('gigs.create');
Route::post('/admin/store-gig', [GigController::class, 'store'])->name('gigs.store');


Route::get('/admin/view-gigs', [GigController::class, 'index'])->name('gigs.index');
Route::delete('/admin/delete-gig/{id}', [GigController::class, 'destroy'])->name('gigs.destroy');
Route::post('/admin/delete-all-gigs', [GigController::class, 'deleteAll'])->name('gigs.deleteAll');

Route::get('/admin/edit-gig/{id}', [GigController::class, 'edit'])->name('gigs.edit');
Route::post('/admin/update-gig/{id}', [GigController::class, 'update'])->name('gigs.update');

Route::get('/admin/add-course', [CourseController::class, 'create'])->name('courses.create');
Route::post('/admin/store-course', [CourseController::class, 'store'])->name('courses.store');

Route::get('/admin/view-courses', [CourseController::class, 'index'])->name('courses.index');
Route::delete('/admin/course/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
Route::post('/admin/delete-all-courses', [CourseController::class, 'deleteAll'])->name('courses.deleteAll');


#Route::get('/', [GigController::class, 'latestGigs'])->name('home');
Route::get('/services', [GigController::class, 'allGigs'])->name('gigs.all');

Route::get('/project/{title}', [ProjectController::class, 'show'])->name('project.detail');
Route::get('/projects', [ProjectController::class, 'allProjects'])->name('projects.all');

Route::get('/blogs', [BlogController::class, 'allBlogs'])->name('blogs.all');
Route::get('/blog/{title}', [BlogController::class, 'show'])->name('blogs.show');

Route::get('/courses', [CourseController::class, 'allCourses'])->name('courses.all');
Route::get('/course/{title}', [CourseController::class, 'show'])->name('course.detail');

Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');