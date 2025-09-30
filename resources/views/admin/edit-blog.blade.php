<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Blog | Rozmeen Admin Panel</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #121212;
      color: white;
    }
    .form-card {
      background: white;
      color: black;
      border-radius: 10px;
      box-shadow: 0 0 15px #FFD70055;
      animation: fadeIn 0.8s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .toggle-btn {
      position: fixed;
      top: 15px;
      left: 15px;
      font-size: 24px;
      color: #FFD700;
      background: transparent;
      border: none;
      z-index: 1000;
    }
  </style>
</head>
<body>

<!-- Toggle Button (if sidebar needed) -->
<button class="toggle-btn" onclick="alert('Sidebar toggle here')"><i class="fas fa-bars"></i></button>

<div class="container mt-5 pt-4" style="margin-left: 60px;">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="form-card p-5">
        <h3 class="mb-4 text-center text-dark">✏️ Edit Blog</h3>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('blogs.update', $blog->id) }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Blog Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" required>{{ $blog->description }}</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Image 1</label>
            <input type="file" name="image1" class="form-control">
            @if($blog->image1)
              <div class="mt-2">
                <strong>Current:</strong><br>
                <img src="{{ asset('storage/' . $blog->image1) }}" width="150" class="border rounded">
              </div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Image 2</label>
            <input type="file" name="image2" class="form-control">
            @if($blog->image2)
              <div class="mt-2">
                <strong>Current:</strong><br>
                <img src="{{ asset('storage/' . $blog->image2) }}" width="150" class="border rounded">
              </div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">File (PDF/DOC optional)</label>
            <input type="file" name="file" class="form-control">
            @if($blog->file)
              <div class="mt-2">
                <strong>Current File:</strong>
                <a href="{{ asset('storage/' . $blog->file) }}" target="_blank" class="btn btn-sm btn-outline-primary">Download</a>
              </div>
            @endif
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success px-4"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary px-4"><i class="fas fa-arrow-left"></i> Cancel</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
