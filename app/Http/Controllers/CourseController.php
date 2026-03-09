<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CourseController extends Controller
{
    // Listar todos os cursos
    public function index()
    {
        $courses = Course::all();

        return response()->json([
            "success" => true,
            "message" => "Courses retrieved successfully",
            "data" => $courses
        ]);
    }

    // Criar um novo curso
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title' => 'required|string',
                'description' => 'nullable|string',
                'workload' => 'nullable|integer'
            ]);

            $course = Course::create($data);

            return response()->json([
                "success" => true,
                "message" => "Course created successfully",
                "data" => $course
            ], 201);

        } catch (QueryException $e) {
            return response()->json([
                "success" => false,
                "message" => "Database error: " . $e->getMessage(),
                "data" => null
            ], 500);
        }
    }

    // Mostrar um curso específico
    public function show($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                "success" => false,
                "message" => "Course not found",
                "data" => null
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Course retrieved successfully",
            "data" => $course
        ]);
    }

    // Atualizar um curso
    public function update(Request $request, $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                "success" => false,
                "message" => "Course not found",
                "data" => null
            ], 404);
        }

        try {
            $data = $request->validate([
                'title' => 'sometimes|required|string',
                'description' => 'sometimes|nullable|string',
                'workload' => 'sometimes|nullable|integer'
            ]);

            $course->update($data);

            return response()->json([
                "success" => true,
                "message" => "Course updated successfully",
                "data" => $course
            ]);

        } catch (QueryException $e) {
            return response()->json([
                "success" => false,
                "message" => "Database error: " . $e->getMessage(),
                "data" => null
            ], 500);
        }
    }

    // Deletar um curso
    public function destroy($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                "success" => false,
                "message" => "Course not found",
                "data" => null
            ], 404);
        }

        try {
            $course->delete();

            return response()->json([
                "success" => true,
                "message" => "Course deleted successfully",
                "data" => null
            ]);

        } catch (QueryException $e) {
            return response()->json([
                "success" => false,
                "message" => "Database error: " . $e->getMessage(),
                "data" => null
            ], 500);
        }
    }
}
