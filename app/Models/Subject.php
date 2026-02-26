<?php

namespace App\Models;
use App\Models\Student;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
     protected $fillable = [
        'subject_name',
        'marks'
    ];
   public function student()
{
    return $this->belongsTo(\App\Models\Student::class);
}
}
