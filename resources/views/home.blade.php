@extends('partials.layout')

@section('title', 'Home')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">Laravel Blog</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($posts as $post)
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ Str::limit($post->body, 150) }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection