<!DOCTYPE html>
<html>
<head>
    <title>View All Blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #121212;
            color: white;
        }
        .table-dark th, .table-dark td {
            color: white;
        }
        .action-btn i {
            font-size: 18px;
        }
        .action-btn.edit {
            color: #0dcaf0;
        }
        .action-btn.delete {
            color: #ff4d4d;
        }
        .card-custom {
            background: #1e1e1e;
            border: 1px solid #FFD700;
            padding: 25px;
            margin-top: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px #FFD70022;
        }
        .topbar {
            background-color: #1f1f1f;
            padding: 10px 20px;
            border-bottom: 1px solid #FFD700;
        }
        .topbar .icon {
            font-size: 24px;
            color: #FFD700;
            cursor: pointer;
        }
        .btn-delete-all {
            float: right;
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<div class="container mt-4">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning mb-3">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <button class="btn btn-danger btn-sm btn-delete-all" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
        <i class="fas fa-trash"></i> Delete All Blogs
    </button>
</div>

<div class="container">
    <div class="card-custom">
        <h3 class="text-warning mb-4">📚 All Blogs</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $index => $blog)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->created_at->format('d M, Y') }}</td>
                        <td>
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="me-3 action-btn edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" class="action-btn delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $blog->id }}" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </a>

                            <!-- Individual Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $blog->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content bg-dark text-white">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Confirm Delete</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete this blog: <strong>{{ $blog->title }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No blogs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Delete All Modal -->
<div class="modal fade" id="deleteAllModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('blogs.deleteAll') }}" method="POST">
            @csrf
            <div class="modal-content bg-dark text-white">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete All</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong>all blogs</strong>? This action cannot be undone!
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete All</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        alert("Sidebar toggle logic here (integrate if sidebar exists)");
    }
</script>

</body>
</html>
