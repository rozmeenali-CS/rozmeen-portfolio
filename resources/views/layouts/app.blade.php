{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Rozmeen Portfolio')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6fa;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #000; /* DARK BLUE */
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #00d1b2 !important;
        }

        .section-title {
            color: #0a192f;
            margin-bottom: 40px;
            font-weight: bold;
        }

        .btn-glow {
            background-color: #00d1b2;
            color: #fff;
            font-weight: bold;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            box-shadow: 0 0 10px #00d1b280;
            transition: 0.3s;
        }

        .btn-glow:hover {
            box-shadow: 0 0 25px #00d1b2cc;
            transform: scale(1.05);
        }

        footer {
            background-color: #0a192f;
            color: #ccc;
            padding: 30px;
            text-align: center;
            margin-top: 50px;
        }

        footer a {
            color: #00d1b2;
            margin: 0 8px;
            font-size: 1.2rem;
        }

        footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="#">Rozmeen Ali</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon bg-light"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects.all') }}">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gigs.all') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('blogs.all') }}">Blogs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('courses.all') }}">Courses</a></li>
                   
                </ul>
            </div>
        </div>
    </nav>

    {{-- MAIN --}}
    <main class="mt-5 pt-5">
        @yield('content')
    </main>
 {{-- Footer Section --}}

@section('footer')
    <footer class="text-center text-white py-4" style="background-color: #000;">
        <p class="mb-1">&copy; {{ date('Y') }} Rozmeen Ali | All rights reserved.</p>
        <small>Email: rozmeenali413@gmail.com</small><br>
        <a href="https://linkedin.com/in/rozmeen-ali-butt-62b573357" target="_blank"><i class="bi bi-linkedin"></i></a>
        <a href="https://www.instagram.com/rozmeen.cs/" target="_blank"><i class="bi bi-instagram"></i></a>
        <a href="https://www.youtube.com/@RozmeenAli-CS" target="_blank"><i class="bi bi-youtube"></i></a>
        <a href="https://wa.me/03104797276" target="_blank"><i class="bi bi-whatsapp"></i></a>
    </footer>
@show
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
