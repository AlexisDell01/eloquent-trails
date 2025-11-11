@props(['post', 'showActions' => false])

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">{{ $post->title }}</h5>
        <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
        <small class="text-muted">Por {{ $post->author }} • {{ $post->created_at->format('d/m/Y') }}</small>
        
        @if($showActions)
            <div class="mt-3">
                <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary btn-sm">Leer más</a>
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary btn-sm">Editar</a>
            </div>
        @endif
    </div>
</div>