<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'text_en', 'text_id', 'note',
    ];
}

