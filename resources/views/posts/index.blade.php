@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-4">Мэдээнүүд</h2>

<a href="{{ route('posts.create') }}" class="bg-green-600 text-white px-3 py-1">+ Нэмэх</a>

<div class="mt-4 space-y-4">
@foreach($posts as $post)
    <div class="bg-white p-4 shadow">
        <h3 class="font-bold">{{ $post->title }}</h3>
        <p>{{ $post->content }}</p>
    </div>
@endforeach
</div>

@endsection