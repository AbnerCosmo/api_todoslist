<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Enrollment;
use App\Models\Course;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Um usuário pode ter várias matrículas
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Um usuário pode ter vários cursos através das matrículas
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}
