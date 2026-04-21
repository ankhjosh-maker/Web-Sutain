@extends('layouts.app')

@section('content')

@endsection
@php
$posts = \App\Models\Post::latest()->take(3)->get();
@endphp
@foreach($posts as $post)
<div class="bg-white rounded shadow p-4">
    <h3 class="font-bold">{{ $post->title }}</h3>
    <p class="text-sm text-gray-500">{{ $post->created_at }}</p>
</div>
@endforeach
<div class="bg-white rounded shadow overflow-hidden">
    <div class="relative">
        <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957" class="w-full h-[400px] object-cover">

        <div class="absolute top-0 left-0 w-full h-full bg-black/40 flex items-center">
            <div class="text-white px-10">
                <h1 class="text-4xl font-bold mb-2">Тавтай морилно уу!</h1>
                <p class="text-lg">Сутайн Буянт ХХК - Нийтийн тээврийн үйлчилгээ</p>
            </div>
        </div>
    </div>
</div>
<div class="mt-10">
    <h2 class="text-2xl font-bold mb-4">Манай үйлчилгээ</h2>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="font-bold">Хотын чиглэл</h3>
        </div>

        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="font-bold">Орон нутгийн тээвэр</h3>
        </div>

        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="font-bold">Түрээсийн үйлчилгээ</h3>
        </div>
    </div>
</div>

<div class="mt-10">
    <h2 class="text-2xl font-bold mb-4">Сүүлд нэмэгдсэн мэдээ</h2>

    <div class="grid grid-cols-3 gap-4">

        <div class="bg-white rounded shadow overflow-hidden">
            <img src="https://images.unsplash.com/photo-1517949908116-721e8f2c81c8" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-bold">Шинэ автобус нэмэгдлээ</h3>
                <p class="text-sm text-gray-500">2026-04-21</p>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-bold">Үйлчилгээ сайжирлаа</h3>
                <p class="text-sm text-gray-500">2026-04-20</p>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <img src="https://images.unsplash.com/photo-1483721310020-03333e577078" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-bold">Шинэ чиглэл нээгдлээ</h3>
                <p class="text-sm text-gray-500">2026-04-19</p>
            </div>
        </div>
    </div>
</div>
<footer class="bg-blue-900 text-white mt-10">
    <div class="container mx-auto px-4 py-6">
        <h3 class="font-bold mb-2">Холбоо барих</h3>
        <p>Хаяг: Улаанбаатар, Монгол</p>
        <p>Утас: 1234-5678</p>
        <p>Имэйл: info@sutain.mn</p>
    </div>
</footer>
