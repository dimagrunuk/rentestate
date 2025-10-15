<?php
     
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
     
class PostController extends Controller
{
    // Вивести всі пости
    public function index()
    {   
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    // Форма створення поста   
    public function create()
    {
        return view('posts.create');
    }

    // Зберегти новий пост
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        Post::create($request->all());
        return redirect()->route('posts.index')->with('success', 'Пост створено!');
    }

    // Показати конкретний пост
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // Форма редагування поста
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }       

    // Оновити існуючий пост
    public function update(Request $request, Post $post)
    {   
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);
        
        $post->update($request->all());
        return redirect()->route('posts.index')->with('success', 'Пост оновлено!');
    }

    // Видалити пост
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Пост видалено!');
    }
}
