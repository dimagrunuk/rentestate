@extends('layouts.app')

@section('content')
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-lg rounded-xl">
      <h1 class="text-4xl font-extrabold text-pink-600 mb-4">
          Головна сторінка
      </h1>
      <p class="text-lg text-gray-700 leading-relaxed">
          Вітаю 👋 Це перевірка роботи Tailwind у Laravel.
      </p>
      <a href="/posts" 
         class="inline-block mt-6 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
         Перейти до постів
      </a>
  </div>
@endsection
