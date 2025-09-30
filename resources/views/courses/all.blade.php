@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="text-center fw-bold text-info mb-5 animate__animated animate__fadeInDown">📚 All Courses</h2>

    <div class="row">
        @foreach($courses as $course)
            <div class="col-md-4 mb-5">
                <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden course-card animate__animated animate__zoomIn">
                    <div class="overflow-hidden">
                        <img src="{{ asset('storage/' . $course->image) }}" 
                             class="card-img-top course-img" 
                             alt="{{ $course->title }}" 
                             style="height: 200px; object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-primary">{{ $course->title }}</h5>
                        <a href="{{ route('course.detail', $course->title) }}" 
                           class="btn btn-outline-info mt-auto fw-semibold rounded-pill">
                            View Detail →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $courses->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- 🔥 Custom Animation Styles --}}
<style>
    .course-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .course-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .course-img {
        transition: transform 0.4s ease;
    }

    .course-card:hover .course-img {
        transform: scale(1.05);
    }

    .card-title {
        font-size: 1.25rem;
    }
</style>
@endsection
