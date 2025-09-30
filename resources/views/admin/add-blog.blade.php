<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Blog | Rozmeen Admin Panel</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.1/tinymce.min.js" referrerpolicy="origin"></script>
  <style>
    body {
      background-color: #121212;
      color: white;
      overflow-x: hidden;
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
    .sidebar {
      position: fixed;
      top: 0;
      left: -250px;
      width: 250px;
      height: 100vh;
      background-color: #1f1f1f;
      border-right: 2px solid #FFD700;
      padding-top: 60px;
      transition: left 0.4s ease;
      z-index: 999;
    }
    .sidebar.active {
      left: 0;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      margin: 5px 15px;
      border-radius: 8px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
    }
    .sidebar a:hover {
      background-color: #FFD700;
      color: #000;
      transform: scale(1.05);
    }
    .form-card {
      background: white;
      color: black;
      border-radius: 10px;
      box-shadow: 0 0 15px #FFD70055;
      animation: fadeIn 1s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<!-- Toggle Button -->
<button class="toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <a href="#" onclick="toggleSidebar()"><i class="fas fa-times"></i> Close</a>
  <a href="{{ route('blogs.create') }}"><i class="fas fa-plus-circle"></i> Add Blog</a>
  <a href="{{ route('blogs.index') }}"><i class="fas fa-eye"></i> View Blogs</a>
  <a href="#"><i class="fas fa-plus"></i> Add Project</a>
  <a href="#"><i class="fas fa-briefcase"></i> View Projects</a>
  <a href="#"><i class="fas fa-plus-square"></i> Add Gigs</a>
  <a href="#"><i class="fas fa-star"></i> View Gigs</a>
  <a href="#"><i class="fas fa-book"></i> Add Course</a>
  <a href="#"><i class="fas fa-chalkboard-teacher"></i> View Course</a>
  <hr style="border-color: #FFD700; margin: 10px 20px;">
  <a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Form Content -->
<div class="container mt-5 pt-4" style="margin-left: 60px;">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="form-card p-5">
        <h3 class="mb-4 text-center text-dark">Add New Blog</h3>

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

        <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
            <label class="form-label">Blog Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
			<textarea id="description" name="description" class="form-control" rows="10"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Image 1 (required)</label>
            <input type="file" name="image1" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Image 2 (optional)</label>
            <input type="file" name="image2" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">File (PDF/DOC optional)</label>
            <input type="file" name="file" class="form-control">
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success px-4"><i class="fas fa-save"></i> Submit</button>
            <button type="reset" class="btn btn-danger px-4"><i class="fas fa-trash"></i> Reset</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<!-- Sidebar Toggle Script -->
<script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');

  function toggleSidebar() {
    sidebar.classList.toggle('active');
  }

  toggleBtn.addEventListener('click', toggleSidebar);
</script>




<script>
  tinymce.init({
    selector: '#description',
    height: 400,
    menubar: false,
    plugins: [
      'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
      'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
      'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | formatselect | bold italic underline | ' +
             'alignleft aligncenter alignright alignjustify | ' +
             'bullist numlist outdent indent | removeformat | help',
    branding: false // disables "Powered by TinyMCE" footer
  });
</script>




</body>
</html>
