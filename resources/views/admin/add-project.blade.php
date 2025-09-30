<!DOCTYPE html>
<html>
<head>
    <title>Add Project | Rozmeen Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.1/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        body {
            background-color: #121212;
            color: white;
        }
        .form-card {
            background: white;
            color: black;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 0 20px #FFD70066;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(30px); }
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
            z-index: 999;
        }
    </style>
</head>
<body>



<div class="container mt-5 pt-4" style="margin-left: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">
                <h3 class="mb-4 text-center text-dark">🚀 Add New Project</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tool Usage <span class="text-danger">*</span></label>
                        <input type="text" name="tool_usage" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                       <textarea id="description" name="description" class="form-control" rows="10"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Project Link (Optional)</label>
                        <input type="url" name="link" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File Upload (Optional: ZIP/PDF/DOC/PPT)</label>
                        <input type="file" name="file" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4"><i class="fas fa-plus"></i> Add Project</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary px-4"><i class="fas fa-arrow-left"></i> Dashboard</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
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
