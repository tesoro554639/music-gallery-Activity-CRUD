<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="mb-4">Submission #{{ $submission->id }}</h1>
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">{{ $submission->music_name }}</h5>
            <p class="card-text">Assignment: {{ $submission->assignment_title ?? '-' }}</p>
            <p class="card-text">Status: <strong>{{ ucfirst($submission->status) }}</strong></p>
            <p class="card-text"><small class="text-muted">Created at: {{ $submission->created_at->format('Y-m-d H:i') }}</small></p>
            <a href="{{ route('submissions.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('submissions.edit', $submission->id) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>