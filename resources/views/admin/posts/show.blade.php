@extends('partials.layout')
@section('content')
    <div class="py-6">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h1 class="card-title text-2xl">{{ $post->title }}</h1>
                <p class="whitespace-pre-line">{{ $post->body }}</p>
                <div class="card-actions justify-end mt-4">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-warning">Muuda</a>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Tagasi</a>
                </div>
            </div>
        </div>
    </div>
@endsection
