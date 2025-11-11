@extends('layouts.app')

@section('title', 'Todos los Posts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/general.css') }}">
@endpush

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Todos los Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Nuevo Post</a>
    </div>

    @forelse($posts as $post)
        <x-post-card :post="$post" :show-actions="true" />
    @empty
        <div class="alert alert-info">
            No hay posts publicados aún.
        </div>
    @endforelse
@endsection