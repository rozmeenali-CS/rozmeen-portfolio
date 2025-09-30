<!DOCTYPE html>
<html>
<head>
    <title>View All Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: white;
        }
        .card-custom {
            background: #1e1e1e;
            border: 1px solid #FFD700;
            padding: 25px;
            margin-top: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px #FFD70022;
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
    </style>
</head>
<body>
<div class="container">
    <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-warning">🧩 All Projects</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning">
                <i class="fas fa-arrow-left"></i> Go to Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Delete All Projects Button -->
        <button type="button" class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
            <i class="fas fa-trash-alt"></i> Delete All Projects
        </button>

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
            @forelse($projects as $index => $project)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->created_at->format('d M, Y') }}</td>
                    <td>
                        <a href="{{ route('projects.edit', $project->id) }}" class="me-3 action-btn edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Trigger Delete Modal -->
                        <button type="button" class="btn btn-link p-0 m-0 action-btn delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $project->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>

                        <!-- Individual Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $project->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $project->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-dark text-white border-danger">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $project->id }}">Confirm Deletion</h5>
                                        <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>"{{ $project->title }}"</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <form method="POST" action="{{ route('projects.destroy', $project->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Delete Modal -->
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No projects found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Delete All Projects Modal -->
<div class="modal fade" id="deleteAllModal" tabindex="-1" aria-labelledby="deleteAllModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-warning">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteAllModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete <strong>all projects</strong>?
      </div>
      <div class="modal-footer">
        <form action="{{ route('projects.deleteAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Yes, Delete All</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
