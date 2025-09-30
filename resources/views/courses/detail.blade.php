@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg p-4 rounded-4 border-0 animate__animated animate__fadeIn">
        <h1 class="display-5 fw-bold text-primary mb-4">{{ $course->title }}</h1>

        <h4 class="text-secondary">📝 Description</h4>
        <p class="fs-5">{{ $course->description }}</p>

        <h4 class="text-secondary mt-4">📁 Downloadable Files</h4>
        <a href="{{ asset('storage/' . $course->file1) }}" class="btn btn-outline-success me-3 mb-2" download>⬇️ File 1</a>
        <a href="{{ asset('storage/' . $course->file2) }}" class="btn btn-outline-success mb-2" download>⬇️ File 2</a>

        <h4 class="text-secondary mt-4">🔗 Course Link</h4>
        <a href="{{ $course->link }}" target="_blank" class="btn btn-dark">Go to Course</a>

        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="img-fluid rounded shadow mt-4">
    </div>
</div>
@endsection
