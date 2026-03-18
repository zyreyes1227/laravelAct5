<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .btn { padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 14px; cursor: pointer; border: none; }
        .btn-green { background: #4CAF50; color: white; }
        .btn-blue { background: #2196F3; color: white; }
        .btn-orange { background: #FF9800; color: white; }
        .btn-red { background: #f44336; color: white; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .card { background: white; padding: 20px; border-radius: 8px; margin: 15px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h3 { margin: 0 0 10px; color: #333; }
        .card p { color: #666; margin: 0 0 15px; }
        .actions { display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
    <h1>📝 Blog Posts</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-green">+ Create New Post</a>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @foreach($posts as $post)
        <div class="card">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->body }}</p>
            <div class="actions">
                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-blue">View</a>
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-orange">Edit</a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-red" onclick="return confirm('Delete this post?')">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</body>
</html>