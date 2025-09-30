<!DOCTYPE html>
<html>
<head>
    <title>Add Gig | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: white;
        }
        .form-card {
            background: white;
            color: black;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 25px #FFD70044;
            animation: zoomIn 0.4s ease;
        }
        @keyframes zoomIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .btn-custom {
            background-color: #FFD700;
            color: #121212;
            border: none;
        }
        .btn-custom:hover {
            background-color: #e6c200;
        }
    </style>
</head>
<body>

<div class="container mt-5 pt-4" style="margin-left: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">
                <h3 class="text-center mb-4">🛒 Add New Gig</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('gigs.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Gig Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Fiverr / External Link</label>
                        <input type="url" name="link" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Gig Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-custom px-4">
                            <i class="fas fa-plus"></i> Add Gig
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary px-4">
                            <i class="fas fa-arrow-left"></i> Go to Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
