@extends('layouts.blog')
@section('title', 'Blog')
@section('content')

<a href="{{ route('blog.index') }}">Back to blogs</a>

<form action="{{ route('blog.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="title">
    <input type="text" name="description" placeholder="description">
    <input type="text" name="author" placeholder="author">
    <button type="submit">Save the blog</button>
</form>
@endsection