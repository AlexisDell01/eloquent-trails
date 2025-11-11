@extends('layouts.blog')
@section('title', 'Blog')
@section('content')
<a href="{{ route('blog.index') }}">Back to blogs</a>

<h1>{{ $blog->title }}</h1>
<h3>{{ $blog->description }}</h3>
<p>by: {{ $blog->author }}</p>
@endsection
