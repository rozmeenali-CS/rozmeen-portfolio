@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center fw-bold mb-5 text-warning animate__animated animate__fadeInDown">✨ All Portfolio Projects</h2>

    <div class="row">
        @foreach($projects as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 animate__animated animate__fadeInUp" style="transition: 0.4s;">
                    <img src="{{ asset('storage/' . $project->image) }}"
                         class="card-img-top rounded-top-4"
                         alt="{{ $project->title }}"
                         style="height: 220px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title fw-semibold text-primary">{{ $project->title }}</h5>
                        <p class="card-text text-muted small">🛠 {{ $project->tool_usage }}</p>
                        <a href="{{ route('project.detail', $project->title) }}"
                           class="btn btn-outline-dark btn-sm rounded-pill mt-2 px-4 fw-bold hover-glow">
                           🔍 View Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links() }}
    </div>
</div>

{{-- 🎨 Extra Styling --}}
<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    transition: 0.4s ease;
}

.hover-glow:hover {
    background-color: #000;
    color: #fff;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    transition: 0.3s ease-in-out;
}
</style>

{{-- ✅ Animate.css --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
