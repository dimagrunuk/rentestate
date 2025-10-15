{{-- resources/views/posts/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Створити пост')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Створити новий пост</h2>

    {{-- Кнопка назад --}}
    <a href="{{ route('posts.index') }}" class="inline-block mb-4 text-blue-600 hover:underline">← Назад до списку постів</a>

    <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="title" class="block text-sm font-medium">Заголовок</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label for="content" class="block text-sm font-medium">Зміст</label>
            <textarea name="content" id="content" rows="5" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Створити</button>
    </form>
@endsection
