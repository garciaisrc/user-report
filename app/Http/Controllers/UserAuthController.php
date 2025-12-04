<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserAuthController extends Controller
{
    /**
     * Registrar un nuevo usuario.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), //Hash
        ]);
        $token = $user->createToken('Personal Access Token')->plainTextToken;
        return response()->json(compact('user', 'token'), 201);
    }

    /**
     * Iniciar sesión.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            $token = $user->createToken('Personal Access Token')->plainTextToken;
            return response()->json(compact('token'));
        }
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    /**
     * Cerrar sesión (invalidar token).
     */
    public function logout(Request $request)
    {
        // Revocar el token actual del usuario
        $request->user()->tokens->each(function ($token) {
            $token->delete();
        });
        return response()->json(['message' => 'Logged out successfully']);
    }
    
    public function listUsers(Request $request)
     {
      $users = User::paginate(10);  
      return response()->json($users);
     }
    public function updateUser(Request $request, $id)
     {
    // Validar la solicitud
        $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'password' => 'nullable|string|min:6', 
          ]);
        if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 400);
    }
        $user = User::find($id);
        if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->has('password')) {
        $user->password = Hash::make($request->password);
    }
        $user->save();
        return response()->json($user);
    }
    public function deleteUser($id)
    {
    $user = User::find($id);
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    $user->delete();
    return response()->json(['message' => 'User deleted successfully']);
    }

}