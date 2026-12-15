<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Auth\Access\AuthorizationException;

class PeticioneController extends Controller
{
    public function index()
    {
        $peticiones = Peticione::with(['files', 'user', 'categoria'])
            ->where('estado', 'aceptada')->latest()->paginate(8);
        return view('peticiones.index', compact('peticiones'));
    }

    public function store(Request $request)
    {
        // Errores funcionales: si falla, Laravel vuelve al formulario con $errors
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'descripcion'  => 'required|string',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'file'         => 'required|image|max:5120', // imagen, máx. 5 MB
        ]);

        // Errores tecnicos
        try {
            $categoria = Categoria::findOrFail($request->input('categoria_id'));

            $peticion = new Peticione($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->user()->associate(Auth::user());
            $peticion->categoria()->associate($categoria);
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';
            $peticion->save();

            if (!$this->fileUpload($request, $peticion->id)) {
                $peticion->delete();
                return back()->withError('Error subiendo la imagen de la petición')->withInput();
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición creada correctamente');
    }

    private function fileUpload(Request $request, $peticione_id)
    {
        $archivo = $request->file('file');
        if (!$archivo) {
            return false;
        }

        $nombre = time() . '_' . Str::random(6) . '.' . $archivo->getClientOriginalExtension();

        // Guarda en storage/app/public/peticiones/<nombre>
        $ruta = Storage::disk('public')->putFileAs('peticiones', $archivo, $nombre);
        if (!$ruta) {
            return false;
        }

        $file = new File();
        $file->name = $nombre;
        $file->file_path = $ruta; // "peticiones/<nombre>"
        $file->peticione_id = $peticione_id;
        return $file->save();
    }

    public function show($id)
    {
        $peticion = Peticione::with(['files', 'user', 'categoria'])->findOrFail($id);
        $populares = Peticione::with('files')->where('id', '!=', $id)
            ->orderByDesc('firmantes')->take(4)->get();
        return view('peticiones.show', compact('peticion', 'populares'));
    }

    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();

            if ($peticion->firmas()->where('user_id', $user->id)->exists()) {
                return back()->withError('Ya has firmado esta petición');
            }

            $peticion->firmas()->attach($user->id);
            $peticion->firmantes = $peticion->firmantes + 1;
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return back()->with('success', 'Petición firmada correctamente');
    }
    public function verCategoria(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);
        $categoria = $peticion->categoria()->get();
        return response()->json(['message' => 'Categoria encontrada', 'data' => $categoria], 200);
    }
    public function verFirmantes(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);
        $firmantes= $peticion->firmantes()->get();
        return response()->json(['message' => 'Firmantes encontrados', 'data' => $firmantes], 200);
    }

    public function updateEstado(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:aceptada,pendiente'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        $peticion->estado = $request->input('estado');
        $peticion->save();
        return response()->json(['message' => 'Peticion modificada', 'data' => $peticion], 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'descripcion'  => 'required|string',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'file'         => 'nullable|image|max:5120', // opcional al editar
        ]);

        try {
            $peticion = Peticione::with('files')->findOrFail($id);
            $this->authorize('update', $peticion);

            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria_id')));
            $peticion->save();

            // Si sube una imagen nueva, sustituye a la anterior
            if ($request->hasFile('file')) {
                foreach ($peticion->files as $antigua) {
                    Storage::disk('public')->delete($antigua->file_path);
                    $antigua->delete();
                }
                if (!$this->fileUpload($request, $peticion->id)) {
                    return back()->withError('Error subiendo la nueva imagen')->withInput();
                }
            }

        } catch (AuthorizationException $exception) {
            return redirect()->route('peticiones.mine')
                ->withError('No tienes permiso para realizar esta acción sobre esa petición');
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición actualizada correctamente');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $peticion = Peticione::with('files')->findOrFail($id);

            $this->authorize('delete', $peticion);
            if ($peticion->firmantes > 0 || $peticion->firmas()->exists()) {
                return back()->withError('No se puede eliminar una petición que ya tiene firmas');
            }

            foreach ($peticion->files as $file) {
                Storage::disk('public')->delete($file->file_path);
            }
            $peticion->delete(); // los registros de files se borran en cascada
        } catch (AuthorizationException $exception) {
            return redirect()->route('peticiones.mine')
                ->withError('No tienes permiso para realizar esta acción sobre esa petición');
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición eliminada correctamente');
    }

    public function listMine(Request $request)
    {
        try {
            $peticiones = Peticione::with(['files', 'user', 'categoria'])
                ->where('user_id', Auth::user()->id)
                ->latest()
                ->paginate(8);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('peticiones.mine', compact('peticiones'));
    }

    public function peticionesFirmadas(Request $request)
    {
        try {
            $peticiones = Auth::user()->firmas()
                ->with(['files', 'user', 'categoria'])
                ->paginate(8);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('peticiones.index', [
            'peticiones' => $peticiones,
            'titulo'     => 'peticiones firmadas',
            'subtitulo'  => 'Las peticiones que has firmado',
        ]);
    }
    public function create(Request $request)
    {
        try {
            $categorias = Categoria::all();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('peticiones.edit-add', compact('categorias'));
    }
    public function edit(Request $request, $id)
    {
        try {
            $peticion = Peticione::with('files')->findOrFail($id);
            $this->authorize('update', $peticion);
            $categorias = Categoria::all();
        } catch (AuthorizationException $exception) {
            return redirect()->route('peticiones.mine')
                ->withError('No tienes permiso para realizar esta acción sobre esa petición');
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('peticiones.edit-add', compact('peticion', 'categorias'));
    }
}
