<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Contacto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(): View
    {
        $contactos = Contacto::with('categoria')->latest()->get();
        return view('contacto.index', compact('contactos'));
    }

    public function create(): View
    {
        $categorias = Categoria::all();
        return view('contacto.create', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'mensaje' => 'required|string|min:5|max:2000',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        Contacto::create($validated);

        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje enviado correctamente.');
    }

    public function edit($id): View
    {
        $contacto = Contacto::findOrFail($id);
        $categorias = Categoria::all();
        return view('contacto.edit', compact('contacto', 'categorias'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'mensaje' => 'required|string|min:5|max:2000',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $contacto = Contacto::findOrFail($id);
        $contacto->update($validated);

        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje actualizado correctamente.');
    }

    public function destroy($id): RedirectResponse
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->delete();

        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje eliminado correctamente.');
    }
}