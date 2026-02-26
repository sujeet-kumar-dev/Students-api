<?php

namespace App\Models;
use App\Models\Subject;

use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
    protected $fillable = [
    'name',
    'class',
    'Roll_no',
    'description'
];
public function subjects()
{
    return $this->hasMany(\App\Models\Subject::class);
}
}
