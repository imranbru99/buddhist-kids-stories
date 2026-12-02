<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JatakaTale extends Model
{
    protected $table = 'jataka_tales';

    protected $fillable = ['story_title', 'moral_line', 'age_band', 'told_on', 'told', 'narrator', 'script'];

    protected $casts = ['told_on' => 'date', 'told' => 'boolean'];
}
