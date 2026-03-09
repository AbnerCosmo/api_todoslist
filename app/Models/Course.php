<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Enrollment;
use App\Models\User;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'workload'
    ];

    // Um curso pode ter várias matrículas
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Um curso pode ter vários usuários via enrollments
    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }
}
