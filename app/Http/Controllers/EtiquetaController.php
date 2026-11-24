<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Etiqueta;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class EtiquetaController extends Controller
{
    public function index()
    {
        $etiquetas = Etiqueta::latest()->get();
        return view('etiquetas.index', ['etiquetas' => $etiquetas]);
    }
    public function create()
    {
        return view('etiquetas.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:2|max:50',
            'color' => 'required|string|min:3|max:20',
        ]);
        Etiqueta::create($validated);
        return redirect()
            ->route('etiquetas.index')
            ->with('success', 'Etiqueta creada correctamente.');
    }
    public function edit($id): View
    {
        $etiqueta = Etiqueta::findOrFail($id);
        return view('etiquetas.edit', ['etiqueta' => $etiqueta]);
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:2|max:50',
            'color' => 'required|string|min:3|max:20',
        ]);
        $etiqueta = Etiqueta::findOrFail($id);
        $etiqueta->update($validated);
        return redirect()
            ->route('etiquetas.index')
            ->with('success', 'Etiqueta actualizada correctamente.');
    }
    public function destroy($id): RedirectResponse
    {
        $etiqueta = Etiqueta::findOrFail($id);
        $etiqueta->delete();
        return redirect()
            ->route('etiquetas.index')
            ->with('success', 'Etiqueta eliminada correctamente.');
    }
}