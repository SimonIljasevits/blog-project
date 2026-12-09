<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title">{{ $post->title }}</h2>
        <p>{{ Str::limit($post->body, 150) }}</p>
        <div class="card-actions justify-end">
            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Loe edasi</a>
        </div>
    </div>
</div>
