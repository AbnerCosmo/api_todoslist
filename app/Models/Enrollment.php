<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;

class Enrollment extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'course_id',
        'enrolled_at'
    ];

    // Matrícula pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Matrícula pertence a um curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
