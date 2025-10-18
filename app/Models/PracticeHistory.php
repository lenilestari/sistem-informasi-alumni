<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','transcript','english_text','indo_text','grammar','vocabulary','examples'
    ];
}

