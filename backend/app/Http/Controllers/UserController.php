<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Listar usuarios.
     */
    public function index()
    {
        return User::with('role')->get();
    }

    /**
     * Crear usuario.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create($validated);

        return response()->json($user->load('role'), 201);
    }

    /**
     * Mostrar usuario.
     */
    public function show(string $id)
    {
        return User::with('role')->findOrFail($id);
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role_id' => 'sometimes|exists:roles,id',
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|min:6'
        ]);

        $user->update($validated);

        return response()->json($user->load('role'));
    }

    /**
     * Eliminar usuario.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ]);
    }
}