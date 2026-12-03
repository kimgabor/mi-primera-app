<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Posts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostsController extends Controller
{
    public function index(): View
    {
        $posts = Posts::with('categoria')->latest()->get();
        return view('posts.index', ['posts' => $posts]);
    }

    public function create(): View
    {
        $categorias = Categoria::all();
        return view('posts.create', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:100',
            'body' => 'required|string|min:10|max:2000',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        Posts::create($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post publicado correctamente.');
    }

    public function edit($id): View
    {
        $post = Posts::findOrFail($id);
        $categorias = Categoria::all();
        return view('posts.edit', compact('post', 'categorias'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:100',
            'body' => 'required|string|min:10|max:2000',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $post = Posts::findOrFail($id);
        $post->update($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'El post se actualizó correctamente.');
    }

    public function destroy($id): RedirectResponse
    {
        $post = Posts::findOrFail($id);
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'El post se eliminó correctamente.');
    }
}