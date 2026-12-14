<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPeticionesController extends Controller
{
    public function index()
    {
        $peticiones = Peticione::with(['files', 'user', 'categoria'])->latest()->paginate(8);
        return view('admin.peticiones.index', compact('peticiones'));
    }

    public function show($id)
    {
        $peticion = Peticione::with(['files', 'user', 'categoria', 'firmas'])->findOrFail($id);
        return view('admin.peticiones.show', compact('peticion'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.peticiones.edit-add', compact('categorias'));
    }

    public function edit($id)
    {
        $peticion = Peticione::with('files')->findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'descripcion'  => 'required|string',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'estado'       => 'required|in:aceptada,pendiente',
            'file'         => 'nullable|image|max:5120',
        ]);

        try {
            $peticion = new Peticione($request->only('titulo', 'descripcion', 'destinatario', 'estado'));
            $peticion->user_id = $request->user()->id;        // la crea el admin
            $peticion->categoria_id = $request->input('categoria_id');
            $peticion->firmantes = 0;
            $peticion->save();

            if ($request->hasFile('file')) {
                $this->guardarImagen($request, $peticion);
            }
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición creada correctamente');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'descripcion'  => 'required|string',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'estado'       => 'required|in:aceptada,pendiente',
            'file'         => 'nullable|image|max:5120',
        ]);

        try {
            $peticion = Peticione::with('files')->findOrFail($id);
            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario', 'estado'));
            $peticion->categoria_id = $request->input('categoria_id');
            $peticion->save();

            // Imagen nueva: sustituye a la anterior (fichero + registro)
            if ($request->hasFile('file')) {
                foreach ($peticion->files as $antigua) {
                    Storage::disk('public')->delete($antigua->file_path);
                    $antigua->delete();
                }
                $this->guardarImagen($request, $peticion);
            }
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición actualizada correctamente');
    }

    public function delete($id)
    {
        try {
            $peticion = Peticione::with('files')->findOrFail($id);

            // Firmada => no se puede borrar (integridad referencial con la tabla pivote)
            if ($peticion->firmantes > 0 || $peticion->firmas()->exists()) {
                return back()->with('error', 'No se puede eliminar una petición que ya tiene firmas');
            }

            foreach ($peticion->files as $file) {
                Storage::disk('public')->delete($file->file_path);
            }
            // No afecta al usuario creador ni a la categoría; los files caen en cascada
            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición eliminada correctamente');
    }

    public function cambiarEstado($id)
    {
        $peticion = Peticione::findOrFail($id);
        $peticion->estado = $peticion->estado === 'aceptada' ? 'pendiente' : 'aceptada';
        $peticion->save();

        return back()->with('success', 'Estado cambiado a "' . $peticion->estado . '"');
    }

    private function guardarImagen(Request $request, Peticione $peticion): void
    {
        $archivo = $request->file('file');
        $nombre = time() . '_' . Str::random(6) . '.' . $archivo->getClientOriginalExtension();
        $ruta = Storage::disk('public')->putFileAs('peticiones', $archivo, $nombre);

        File::create([
            'name'         => $nombre,
            'file_path'    => $ruta,
            'peticione_id' => $peticion->id,
        ]);
    }
}
