<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUsersController extends Controller
{
    public function index()
    {
        $users = User::withCount(['peticiones', 'firmas'])->orderBy('id')->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    public function create()
    {
        return view('admin.users.edit-add');
    }

    public function show($id)
    {
        $user = User::with(['peticiones', 'firmas'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => 'required|in:1,2',
            'password' => 'required|string|min:6',
        ]);

        $user = new User();
        $user->name = $datos['name'];
        $user->email = $datos['email'];
        $user->role = $datos['role'];
        $user->password = $datos['password'];   // el cast 'hashed' del modelo lo cifra
        $user->email_verified_at = now();       // lo crea el admin: sin verificación por correo
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado correctamente');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-add', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $datos = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'  => 'required|in:1,2',
            'password' => 'nullable|string|min:6',
        ]);

        // Un admin no puede quitarse el rol a sí mismo
        if ($user->id === $request->user()->id && (int) $datos['role'] !== 2) {
            return back()->with('error', 'No puedes quitarte el rol de administrador a ti mismo')->withInput();
        }

        $user->name = $datos['name'];
        $user->email = $datos['email'];
        $user->role = $datos['role'];
        if (!empty($datos['password'])) {
            $user->password = $datos['password']; // el cast 'hashed' del modelo lo cifra
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function delete(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes eliminarte a ti mismo');
        }
        if ($user->firmas()->exists()) {
            return back()->with('error', 'No se puede eliminar un usuario que ha firmado peticiones');
        }
        if ($user->peticiones()->exists()) {
            return back()->with('error', 'No se puede eliminar un usuario que tiene peticiones creadas');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado correctamente');
    }
}
