<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contacto;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class ContactoController extends Controller
{
    public function index()
    {
        $mensajes = Contacto::latest()->get();
        return view('contacto.index', ['mensajes' => $mensajes]);
    }
    public function create()
    {
        return view('contacto.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'mensaje' => 'required|string|min:10|max:1000',
        ]);
        Contacto::create($validated);
        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje de contacto enviado correctamente.');
    }
    public function edit($id): View
    {
        $mensaje = Contacto::findOrFail($id);
        return view('contacto.edit', ['mensaje' => $mensaje]);
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'mensaje' => 'required|string|min:10|max:1000',
        ]);
        $mensaje = Contacto::findOrFail($id);
        $mensaje->update($validated);
        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje actualizado correctamente.');
    }
    public function destroy($id): RedirectResponse
    {
        $mensaje = Contacto::findOrFail($id);
        $mensaje->delete();
        return redirect()
            ->route('contacto.index')
            ->with('success', 'Mensaje eliminado correctamente.');
    }
}