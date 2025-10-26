@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold my-8">{{ $post->title }}</h1>
        <p class="text-gray-600">
            Posted by {{ $post->user->name }} in <a href="#">{{ $post->category->name }}</a>
        </p>
        <div class="prose mt-4">
            {!! nl2br(e($post->content)) !!}
        </div>
        <div class="mt-4">
            Tags:
            @foreach ($post->tags as $tag)
                <a href="#" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2">{{ $tag->name }}</a>
            @endforeach
        </div>
    </div>
@endsection
