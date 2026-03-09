<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // ← necessário para hashing

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return response()->json([
            "success" => true,
            "message" => "Users retrieved successfully",
            "data" => $users
        ]);
    }

    public function store(Request $request)
    {
        // Validação
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6' // adiciona senha
        ]);

        // Criação do usuário com hash na senha
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']) // hash aqui
        ]);

        return response()->json([
            "success" => true,
            "message" => "User created successfully",
            "data" => $user
        ], 201);
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "User not found",
                "data" => null
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "User retrieved successfully",
            "data" => $user
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "User not found",
                "data" => null
            ], 404);
        }

        $user->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "User updated successfully",
            "data" => $user
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "User not found",
                "data" => null
            ], 404);
        }

        $user->delete();

        return response()->json([
            "success" => true,
            "message" => "User deleted successfully",
            "data" => null
        ]);
    }

    public function getCourses($id)
    {
        $user = User::with('courses')->find($id);

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "User not found",
                "data" => null
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Courses retrieved successfully",
            "data" => [
                "user" => $user->name,
                "courses" => $user->courses
            ]
        ]);
    }
}
