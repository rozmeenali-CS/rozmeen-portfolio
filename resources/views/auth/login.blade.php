<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #0e0e0e;
            color: white;
        }
        .login-card {
            background-color: #1a1a1a;
            border: 1px solid #FFD700;
            box-shadow: 0 0 20px #FFD70033;
            animation: fadeIn 1s ease;
        }
        .form-label {
            color: #FFD700;
        }
        .btn-gold {
            background-color: #FFD700;
            color: black;
        }
        .btn-gold:hover {
            background-color: #e6c200;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="col-md-5 p-4 rounded login-card">

            <h2 class="text-center mb-4" style="color: #FFD700;">Admin Login</h2>

            @if ($errors->any())
                <div class="alert alert-danger fade show">
                    @foreach ($errors->all() as $error)
                        <div>- {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" class="form-control bg-dark text-white border-warning" name="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control bg-dark text-white border-warning" name="password" required>
                </div>

                <button type="submit" class="btn btn-gold w-100 mt-3">Login</button>
				 <a  href="{{ route('home') }}#home" class="btn btn-gold w-100 mt-3" >Home</a>
            </form>
        </div>
    </div>

</body>
</html>
