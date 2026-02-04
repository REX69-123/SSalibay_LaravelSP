<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'course',
    ];
}