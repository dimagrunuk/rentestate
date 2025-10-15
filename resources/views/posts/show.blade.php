{{-- resources/views/posts/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Перегляд поста')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Перегляд поста</h2>

    {{-- Назад до списку --}}
    <a href="{{ route('posts.index') }}" class="inline-block mb-4 text-blue-600 hover:underline">← Назад до списку</a>

    <div class="bg-white p-6 rounded shadow-md border border-gray-200">
        <h3 class="text-xl font-semibold mb-2">{{ $post->title }}</h3>
        <p class="text-gray-700">{{ $post->content }}</p>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('posts.edit', $post->id) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                Редагувати
            </a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                  onsubmit="return confirm('Ви впевнені, що хочете видалити цей пост?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Видалити
                </button>
            </form>
        </div>
    </div>
@endsection
