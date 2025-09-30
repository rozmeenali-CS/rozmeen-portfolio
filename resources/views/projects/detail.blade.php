@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg p-5 rounded-4 border-0 bg-white animate__animated animate__fadeInUp" style="transition: all 0.4s ease;">

        <h1 class="display-4 fw-bold text-primary mb-4 text-center animate__animated animate__fadeInDown">
            {{ $project->title }}
        </h1>

        <div class="mb-4">
            <h4 class="text-secondary mb-2">🛠 Tools Used</h4>
            <p class="fs-5 text-dark">{{ $project->tool_usage }}</p>
        </div>

        <div class="mb-4">
            <h4 class="text-secondary mb-2">📝 Description</h4>
            <p class="fs-5 text-muted lh-lg">{!! $project->description !!}</p>
        </div>

        <div class="mb-4">
            <h4 class="text-secondary mb-2">📁 Download Project</h4>
            <a href="{{ asset('storage/' . $project->file) }}"
               class="btn btn-success btn-lg rounded-pill shadow download-btn me-3"
               download>
                ⬇️ Download ZIP
            </a>
        </div>

        <div class="mb-4">
            <h4 class="text-secondary mb-2">🔗 View GitHub Repo</h4>
            <a href="{{ $project->link }}"
               target="_blank"
               class="btn btn-dark btn-lg rounded-pill shadow github-btn">
                🚀 Open GitHub
            </a>
        </div>

        <div class="mt-5 text-center">
            <img src="{{ asset('storage/' . $project->image) }}"
                 alt="{{ $project->title }}"
                 class="img-fluid rounded-4 shadow-lg project-img animate__animated animate__zoomIn"
                 style="max-height: 500px; object-fit: cover;">
        </div>
    </div>
</div>

{{-- 🎨 Custom CSS --}}
<style>
.download-btn:hover {
    background-color: #28a745;
    box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
    transform: scale(1.05);
    transition: 0.3s ease;
}

.github-btn:hover {
    background-color: #000;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    transform: scale(1.05);
    transition: 0.3s ease;
}

.project-img {
    transition: transform 0.4s ease;
}

.project-img:hover {
    transform: scale(1.03);
}
</style>

{{-- ✅ Animate.css CDN --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
