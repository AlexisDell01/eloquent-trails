<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        Post::create([
            'title' => 'Nuevo Post',
            'slug' => 'mi-primer-post',
            'content' => 'Contenido del post',
            'author' => 'Alexis Deell',
            'published' => true
        ]);

        return redirect()->route('posts.index')
        ->with('error', 'Post creado exitosamente!');

    }
    
}
