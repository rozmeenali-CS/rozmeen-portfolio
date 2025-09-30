@extends('layouts.app')

@section('title', 'All Services')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-5 display-5 text-warning">✨ All Fiverr Gigs</h2>

    <div class="row justify-content-center">
        @foreach ($gigs as $gig)
        <div class="col-md-4 mb-5">
            <div class="card gig-card h-100 border-0 shadow-lg rounded-4 overflow-hidden" style="transition: all 0.3s ease;">
                <img src="{{ asset('storage/' . $gig->image) }}" class="card-img-top" alt="{{ $gig->title }}"
                     style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark">{{ $gig->title }}</h5>
                    <a href="{{ $gig->fiverr_link }}" 
                       target="_blank" 
                       class="mt-auto btn btn-outline-warning fw-semibold rounded-pill px-4 py-2 gig-btn">
                        🚀 View on Fiverr
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $gigs->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Custom CSS for animations and style --}}
<style>
.gig-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
.gig-card:hover img {
    transform: scale(1.05);
}
.gig-btn:hover {
    background-color: #ffcc00;
    color: black;
    transition: 0.3s ease;
    box-shadow: 0 5px 15px rgba(255, 204, 0, 0.4);
}
</style>
@endsection
