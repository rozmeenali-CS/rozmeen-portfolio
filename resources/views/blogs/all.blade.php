@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="text-center fw-bold mb-5 display-5 text-warning animate__animated animate__fadeInDown">📝 All Blog Posts</h2>

    <div class="row justify-content-center">
        @foreach($blogs as $blog)
        <div class="col-md-4 mb-5 animate__animated animate__zoomIn">
            <div class="card h-100 shadow-lg rounded-4 overflow-hidden blog-card" style="transition: all 0.4s ease;">
                <img src="{{ asset('storage/' . $blog->image1) }}" 
                     class="card-img-top" 
                     alt="{{ $blog->title }}" 
                     style="height: 220px; object-fit: cover;">

                <div class="card-body d-flex flex-column p-4 bg-light">
                    <h5 class="card-title fw-bold text-dark mb-3">{{ $blog->title }}</h5>
                    <a href="{{ route('blogs.show', $blog->title) }}" 
                       class="btn btn-outline-primary rounded-pill mt-auto fw-bold px-4 py-2 shadow-sm animate__animated animate__fadeInUp">
                        🚀 Continue Reading →
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Animation + Hover Effects --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
.blog-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
}
.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: white;
    box-shadow: 0 5px 20px rgba(13, 110, 253, 0.5);
    transition: all 0.3s ease-in-out;
}
</style>
@endsection
