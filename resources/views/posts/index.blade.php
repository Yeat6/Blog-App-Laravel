@extends('layouts.main')

@section('title', 'Posts')

@section('content')
    <h2>Today's Posts</h2>

    <ul class="list-group">
        @foreach ($posts as $post)
            <li class="list-group-item align-items-center mb-3">
                <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                <span class="badge bg-primary ms-2">{{ $post->comments->count() }}</span>
                <span class="text-muted small">Created by {{ $post->user->name }}</span>
                <p>{{ $post->content }}</p>
                <div>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>

                </div>

            </li>

        @endforeach
    </ul>
@endsection