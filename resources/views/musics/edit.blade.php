<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Music</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Music Gallery</h1>
    </div>

    <div class="form-container" style="margin-top: 50px; margin-left: 200px; margin-right: 200px;">
        <h1 class="form-title fw-bold">Edit Music</h1>
        <form action="{{ route('musics.update', $music->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $music->title }}" required>
            </div>

            <div class="mb-3">
                <label for="artist">Artist</label>
                <input type="text" name="artist" id="artist" class="form-control" value="{{ $music->artist }}" required>
            </div>

            <div class="mb-3">
                <label for="genre">Genre</label>
                <input type="text" name="genre" id="genre" class="form-control" value="{{ $music->genre }}" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-outline-dark">Save Music</button>
                <a href="{{ route('musics.index') }}" class="btn btn-outline-dark">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>