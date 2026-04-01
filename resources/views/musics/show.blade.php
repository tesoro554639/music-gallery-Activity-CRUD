<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Music Gallery</h1>
    </div>

    <div class="container mt-5">
        <h2>{{ $music->title }}</h2>
        <p><strong>Artist:</strong> {{ $music->artist }}</p>
        <p><strong>Genre:</strong> {{ $music->genre }}</p>
        <a href="{{ route('musics.index') }}" class="btn btn-outline-dark">Back</a>
    </div>
</body>
</html>