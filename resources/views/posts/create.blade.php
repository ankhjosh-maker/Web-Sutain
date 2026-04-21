@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-4">Мэдээ нэмэх</h2>

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Гарчиг" class="border p-2 w-full mb-3">

    <textarea name="content" placeholder="Агуулга" class="border p-2 w-full mb-3"></textarea>

    <input type="file" name="file" class="mb-3">

    <button class="bg-blue-600 text-white px-4 py-2">Хадгалах</button>
</form>

@endsection