<!DOCTYPE html>
<html>
<head>
    <title>Edit Project | Admin Panel</title>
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
            padding: 25px;
            box-shadow: 0 0 20px #FFD70066;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .toggle-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            font-size: 24px;
            color: #FFD700;
            background: transparent;
            border: none;
        }
    </style>
</head>
<body>

<button class="toggle-btn" onclick="alert('Sidebar toggle here')"><i class="fas fa-bars"></i></button>

<div class="container mt-5 pt-4" style="margin-left: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">
                <h3 class="text-center mb-4">✏️ Edit Project</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('projects.update', $project->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Tool Usage</label>
                        <input type="text" name="tool_usage" class="form-control" value="{{ $project->tool_usage }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="5" required>{{ $project->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Current Image:</label><br>
                        <img src="{{ asset('storage/' . $project->image) }}" width="150" class="mb-2" />
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Leave blank to keep existing.</small>
                    </div>

                    <div class="mb-3">
                        <label>Project Link</label>
                        <input type="url" name="link" class="form-control" value="{{ $project->link }}">
                    </div>

                    <div class="mb-3">
                        <label>Current File:</label><br>
                        @if($project->file)
                            <a href="{{ asset('storage/' . $project->file) }}" target="_blank">View Current File</a><br>
                        @else
                            <span class="text-muted">No file uploaded</span><br>
                        @endif
                        <input type="file" name="file" class="form-control">
                        <small class="text-muted">Leave blank to keep existing.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> Update</button>
                        <a href="{{ route('projects.index') }}" class="btn btn-secondary px-4"><i class="fas fa-arrow-left"></i> Back to Projects</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
