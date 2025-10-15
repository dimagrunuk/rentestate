@extends('layouts.app')

@section('title', 'Список постів')

@section('content')
    <div class="mb-4">
        <a href="{{ route('posts.create') }}" class="text-blue-600 underline">+ Додати пост</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <ul class="space-y-4">
        @foreach ($posts as $post)
            <li class="bg-white p-4 shadow rounded">
                <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                <p class="text-gray-600">{{ $post->content }}</p>
                <div class="mt-2 space-x-2">
                    <a href="{{ route('posts.show', $post) }}" class="text-blue-500">Переглянути</a>
                    <a href="{{ route('posts.edit', $post) }}" class="text-yellow-500">Редагувати</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500">Видалити</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
