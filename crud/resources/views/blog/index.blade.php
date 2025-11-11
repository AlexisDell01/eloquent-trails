@extends('layouts.blog')
@section('title', 'Blog')
@section('content')
<div>

    <a href="{{ route('blog.create') }}">Create new blog</a>
    <ul>
        @forelse ($blogs as $blog)
            <li><a href="{{ route('blog.show', $blog->id) }}">{{ $blog->title }} |</a>
                <a href="{{ route('blog.edit', $blog->id) }}">Edit blog |</a>
                <form action="{{ route('blog.destroy', $blog->id) }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <input type="submit" value="Delete" />
                </form>
            </li>
        @empty
            <li>No hay blogs</li>
        @endforelse
    </ul>

</div>
@endsection



