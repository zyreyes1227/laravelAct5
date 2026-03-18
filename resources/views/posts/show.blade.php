<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1 { color: #333; border-bottom: 2px solid #2196F3; padding-bottom: 10px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card p { color: #555; font-size: 16px; line-height: 1.7; }
        .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; font-size: 15px; cursor: pointer; border: none; }
        .btn-gray { background: #9E9E9E; color: white; }
        .btn-orange { background: #FF9800; color: white; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .meta { color: #999; font-size: 13px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>{{ $post->title }}</h1>
    <div class="card">
        <div class="meta">Posted on {{ $post->created_at->format('F d, Y') }}</div>
        <p>{{ $post->body }}</p>
        <div class="actions">
            <a href="{{ route('posts.index') }}" class="btn btn-gray">← Back</a>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-orange">Edit</a>
        </div>
    </div>
</body>
</html>
```

