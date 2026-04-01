<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submissions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="mb-4">Submissions</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('submissions.create') }}" class="btn btn-primary mb-3">New Submission</a>

    @if($submissions->isEmpty())
        <div class="alert alert-secondary">No submissions yet. Create one now.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Music name</th>
                    <th>Assignment title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($submissions as $submission)
                    <tr>
                        <td>{{ $submission->id }}</td>
                        <td>{{ $submission->music_name }}</td>
                        <td>{{ $submission->assignment_title }}</td>
                        <td>{{ ucfirst($submission->status) }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('submissions.show', $submission->id) }}" class="btn btn-outline-secondary btn-sm">View</a>
                            <a href="{{ route('submissions.edit', $submission->id) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                            <form action="{{ route('submissions.destroy', $submission->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this submission?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>