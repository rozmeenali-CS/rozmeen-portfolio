<!DOCTYPE html>
<html>
<head>
    <title>View All Gigs</title>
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
            vertical-align: middle;
        }
        .img-thumbnail {
            max-width: 100px;
            height: auto;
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
            <h3 class="text-warning">🛒 All Gigs</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning">
                <i class="fas fa-arrow-left"></i> Go to Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Delete All Button triggers modal -->
        <button type="button" class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
            <i class="fas fa-trash-alt"></i> Delete All Gigs
        </button>

        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Link</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($gigs as $index => $gig)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><img src="{{ asset('storage/' . $gig->image) }}" class="img-thumbnail" alt="Gig Image"></td>
                    <td>{{ $gig->title }}</td>
                    <td><a href="{{ $gig->link }}" target="_blank" class="text-info">{{ $gig->link }}</a></td>
                    <td>{{ $gig->created_at->format('d M, Y') }}</td>
                    <td>
                        <!-- Edit -->
                        <a href="{{ route('gigs.edit', $gig->id) }}" class="me-3 action-btn edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Delete triggers modal -->
                        <button type="button" class="btn btn-link p-0 m-0 action-btn delete"
                                onclick="setDeleteUrl('{{ route('gigs.destroy', $gig->id) }}')"
                                title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No gigs found.</td>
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
        <form action="{{ route('gigs.deleteAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Yes, Delete All</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Delete Single Gig Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="deleteForm">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">⚠️ Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this gig?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
    function setDeleteUrl(url) {
        const form = document.getElementById('deleteForm');
        form.setAttribute('action', url);
    }
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
