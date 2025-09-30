<!DOCTYPE html>
<html>
<head>
    <title>Add Course | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            padding: 30px;
            box-shadow: 0 0 25px #FFD70044;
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

<div class="container mt-5" style="margin-left: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-card">
                <h3 class="text-center mb-4">📘 Add New Course</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Course Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Course Description</label>
                        <textarea id="description" name="description" class="form-control" rows="10"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Course Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label>Course File 1 (required)</label>
                        <input type="file" name="file1" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Course File 2 (optional)</label>
                        <input type="file" name="file2" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>External Link (optional)</label>
                        <input type="url" name="link" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-custom px-4"><i class="fas fa-plus"></i> Add Course</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary px-4">
                            <i class="fas fa-arrow-left"></i> Go to Dashboard
                        </a>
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
