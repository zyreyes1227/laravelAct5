<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1 { color: #333; border-bottom: 2px solid #FF9800; padding-bottom: 10px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input[type=text], textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 15px; box-sizing: border-box; margin-bottom: 15px; }
        textarea { height: 150px; resize: vertical; }
        .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; font-size: 15px; cursor: pointer; border: none; }
        .btn-orange { background: #FF9800; color: white; }
        .btn-gray { background: #9E9E9E; color: white; }
        .error { color: red; font-size: 13px; margin-top: -10px; margin-bottom: 10px; }
        .actions { display: flex; gap: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>🖊️ Edit Post</h1>
    <div class="card">
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label>Title:</label>
            <input type="text" name="title" value="{{ $post->title }}">
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label>Body:</label>
            <textarea name="body">{{ $post->body }}</textarea>
            @error('body') <div class="error">{{ $message }}</div> @enderror

            <div class="actions">
                <button type="submit" class="btn btn-orange">Update Post</button>
                <a href="{{ route('posts.index') }}" class="btn btn-gray">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>