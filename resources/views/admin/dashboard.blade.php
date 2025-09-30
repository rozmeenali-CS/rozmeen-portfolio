<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rozmeen's Admin Panel</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #121212;
      color: white;
      overflow-x: hidden;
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
      transition: 0.3s;
    }

    .sidebar a:hover {
      background-color: #FFD700;
      color: #000;
      transform: scale(1.05);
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

    .header-text {
      color: #FFD700;
      margin-left: 60px;
      animation: fadeDown 1s ease;
    }

    @keyframes fadeDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card-animated {
      animation: slideUp 1s ease;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Sidebar Toggle Button -->
  <button class="toggle-btn" id="sidebarToggle">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <a href="#" onclick="toggleSidebar()"><i class="fas fa-times"></i> Close</a>
    <a href="{{ route('blogs.create') }}" class="{{ request()->is('admin/add-blog') ? 'bg-warning text-dark' : '' }}">
    <i class="fas fa-plus-circle"></i> Add Blog
</a>
    <a href="{{ route('blogs.index') }}"><i class="fas fa-eye"></i> View Blogs</a>
    <a href="{{ route('projects.create') }}"><i class="fas fa-plus"></i> Add Project</a>
    <a href="{{ route('projects.index') }}"><i class="fas fa-briefcase"></i> View Projects</a>
    <a href="{{ route('gigs.create') }}"><i class="fas fa-plus-square"></i> Add Gigs</a>
    <a href="{{ route('gigs.index') }}"><i class="fas fa-star"></i> View Gigs</a>
    <a href="{{ route('courses.create') }}"><i class="fas fa-book"></i> Add Course</a>
    <a href="{{ route('courses.index') }}"><i class="fas fa-chalkboard-teacher"></i> View Courses</a>
	<hr style="border-color: #FFD700; margin: 10px 20px;">

    <a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>

  </div>

  <!-- Main Content -->
  <div class="container-fluid p-4" style="margin-left: 60px;">
    <h2 class="header-text mb-4">Welcome to Rozmeen's Portfolio Admin Panel</h2>

    <div class="row">
      <div class="col-md-4 mb-4 card-animated">
        <div class="card text-white bg-primary shadow">
          <div class="card-body">
            <h5 class="card-title">Blogs</h5>
            <p class="card-text">Manage your blog posts</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4 card-animated">
        <div class="card text-white bg-success shadow">
          <div class="card-body">
            <h5 class="card-title">Projects</h5>
            <p class="card-text">Showcase your work</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4 card-animated">
        <div class="card text-dark bg-warning shadow">
          <div class="card-body">
            <h5 class="card-title">Gigs</h5>
            <p class="card-text">Manage Fiverr gigs</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4 card-animated">
        <div class="card text-white bg-danger shadow">
          <div class="card-body">
            <h5 class="card-title">Courses</h5>
            <p class="card-text">Add or manage course offers</p>
          </div>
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

</body>
</html>
