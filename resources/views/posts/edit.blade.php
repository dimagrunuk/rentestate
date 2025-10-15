{{-- resources/views/posts/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Редагувати пост')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Редагувати пост</h2>

    {{-- Кнопка назад --}}
    <a href="{{ route('posts.index') }}" class="inline-block mb-4 text-blue-600 hover:underline">← Назад до списку</a>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium">Заголовок</label>
            <input type="text" name="title" id="title" value="{{ $post->title }}" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label for="content" class="block text-sm font-medium">Контент</label>
            <textarea name="content" id="content" rows="5" class="w-full border border-gray-300 rounded px-3 py-2">{{ $post->content }}</textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Оновити</button>
    </form>
@endsection
