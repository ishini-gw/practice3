<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'name',
        'section',
        'academic_year',
        'capacity',
        'class_teacher',
        'room_number',
        'description',
        'is_active',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
