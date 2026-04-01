<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'music_name',
        'assignment_title',
        'status',
    ];
}
