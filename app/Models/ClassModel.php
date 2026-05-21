<?php

namespace App\Models;
use App\Models\Teacher;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $fillable = ['name', 'fee'];


public static function boot()
{
    parent::boot();

    static::deleting(function ($class) {
        $class->students()->detach(); // remove all pivot table records
    });
}

   public function students()
{
    return $this->belongsToMany(Student::class, 'class_student', 'class_id', 'student_id');
}

// public function teacher()
// {
//     return $this->belongsTo(Teacher::class);
// }


}




