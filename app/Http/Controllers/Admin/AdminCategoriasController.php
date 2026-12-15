<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('peticiones')->orderBy('nombre')->paginate(10);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.edit-add');
    }

    public function show($id)
    {
        $categoria = Categoria::with('peticiones')->findOrFail($id);
        return view('admin.categorias.show', compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate(['nombre' => 'required|string|max:25']);
        Categoria::create($datos);
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente');
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate(['nombre' => 'required|string|max:25']);
        Categoria::findOrFail($id)->update($datos);
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente');
    }

    public function delete($id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->peticiones()->exists()) {
            return back()->with('error', 'No se puede eliminar una categoría que tiene peticiones asociadas');
        }

        $categoria->delete();
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente');
    }
}
