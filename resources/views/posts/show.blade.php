@extends('partials.layout')
@section('content')
    <div class="py-6">
        <a href="{{ route('home') }}" class="btn btn-ghost mb-4">Tagasi avalehele</a>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h1 class="card-title text-2xl">{{ $post->title }}</h1>
                <p class="whitespace-pre-line">{{ $post->body }}</p>
            </div>
        </div>
    </div>
@endsection
