@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg p-5 rounded-4 border-0 bg-light animate__animated animate__fadeIn">
        
        <h1 class="display-5 fw-bold text-primary mb-4 text-center">
            📝 {{ $blog->title }}
        </h1>

        {{-- Description --}}
        <h4 class="text-secondary fw-bold mb-2">📖 Description</h4>
        <p class="fs-5 mb-4 text-dark">
            {!! $blog->description !!}
        </p>

        {{-- Images --}}
        <h4 class="text-secondary fw-bold mb-3">🖼 Blog Images</h4>
        <div class="row">
            <div class="col-md-6 mb-3 animate__animated animate__zoomIn">
                <img src="{{ asset('storage/' . $blog->image1) }}" class="img-fluid rounded-4 shadow" style="max-height: 300px; object-fit: cover;">
            </div>
            <div class="col-md-6 mb-3 animate__animated animate__zoomIn">
                <img src="{{ asset('storage/' . $blog->image2) }}" class="img-fluid rounded-4 shadow" style="max-height: 300px; object-fit: cover;">
            </div>
        </div>

        {{-- Download --}}
        <h4 class="text-secondary fw-bold mt-4">📁 Download Attachment</h4>
        <a href="{{ asset('storage/' . $blog->file) }}" class="btn btn-outline-success rounded-pill px-4 fw-bold mt-2 animate__animated animate__fadeInUp" download>
            ⬇️ Download File
        </a>
    </div>
</div>

{{-- 🔥 Extra Styling & Animation --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
.card {
    background: #fefefe;
    transition: all 0.4s ease-in-out;
}
.card:hover {
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    transform: scale(1.01);
}

.btn-outline-success:hover {
    background-color: #28a745;
    color: #fff;
    box-shadow: 0 5px 15px rgba(40,167,69,0.4);
    transition: 0.3s ease-in-out;
}
</style>
@endsection
