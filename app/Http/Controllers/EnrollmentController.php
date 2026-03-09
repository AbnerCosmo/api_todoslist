<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{

    public function store(Request $request)
    {

        $data = $request->validate([
            'user_id'=>'required',
            'course_id'=>'required'
        ]);

        $user = User::find($data['user_id']);
        $course = Course::find($data['course_id']);

        if(!$user || !$course){
            return response()->json([
                "success"=>false,
                "message"=>"User or Course not found",
                "data"=>null
            ],404);
        }

        $exists = Enrollment::where('user_id',$data['user_id'])
                    ->where('course_id',$data['course_id'])
                    ->exists();

        if($exists){
            return response()->json([
                "success"=>false,
                "message"=>"Enrollment already exists",
                "data"=>null
            ],400);
        }

        $enrollment = Enrollment::create([
            "user_id"=>$data['user_id'],
            "course_id"=>$data['course_id'],
            "enrolled_at"=>now()
        ]);

        return response()->json($enrollment,201);
    }
}
