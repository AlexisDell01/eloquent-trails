@extends('layouts.blog')
@section('title', 'Blog')
@section('content')
<a href="{{ route('blog.index') }}">Back to blogs</a>

<h1>Edit blog</h1>
<form action="{{ route('blog.update', $blog->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $blog->title }}">
    <input type="text" name="description" value="{{ $blog->description }}">
    <input type="text" name="author" value="{{ $blog->author }}">
    <button type="submit">Update blog</button>
</form>
@endsection