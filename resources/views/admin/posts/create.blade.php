@extends('partials.layout')
@section('content')
    <div class="py-6 max-w-2xl">
        <h1 class="text-2xl font-bold mb-4">Uus postitus</h1>

        <form method="POST" action="{{ route('admin.posts.store') }}">
            @csrf
            @include('admin.posts._form')

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Salvesta</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Tagasi</a>
            </div>
        </form>
    </div>
@endsection
