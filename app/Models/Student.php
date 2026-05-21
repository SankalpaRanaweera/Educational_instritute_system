<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'classroom_id'];

    // public function classroom()
    // {
    //     return $this->belongsTo(Classroom::class);
    // }

    public function classModel() {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

public function classroom()
{
    return $this->belongsTo(ClassModel::class, 'classroom_id');
}

public function classes()
{
    return $this->belongsToMany(ClassModel::class, 'class_student', 'student_id', 'class_id');
}

    
}

