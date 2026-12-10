@extends('partials.layout')
@section('content')
    <div class="py-6 max-w-2xl">
        <h1 class="text-2xl font-bold mb-4">Muuda postitust</h1>

        <form method="POST" action="{{ route('admin.posts.update', $post) }}">
            @csrf
            @method('PUT')
            @include('admin.posts._form', ['post' => $post])

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Salvesta</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Tagasi</a>
            </div>
        </form>
    </div>
@endsection
