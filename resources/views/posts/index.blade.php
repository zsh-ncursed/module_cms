@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold my-8">Blog Posts</h1>
        @foreach ($posts as $post)
            <div class="mb-8">
                <h2 class="text-2xl font-bold"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                <p class="text-gray-600">
                    Posted by {{ $post->user->name }} in <a href="#">{{ $post->category->name }}</a>
                </p>
                <div class="prose">
                    {!! nl2br(e(Str::limit($post->content, 200))) !!}
                </div>
            </div>
        @endforeach

        {{ $posts->links() }}
    </div>
@endsection
