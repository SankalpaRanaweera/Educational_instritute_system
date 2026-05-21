<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'salary'];


    public function teacher()
{
    return $this->belongsTo(Teacher::class);
}

// public function classes()
// {
//     return $this->hasMany(ClassModel::class);
// }


}
