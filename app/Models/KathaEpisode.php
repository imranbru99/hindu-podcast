<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KathaEpisode extends Model
{
    protected $table = 'katha_episodes';

    protected $fillable = ['talk_title', 'speaker_name', 'text_name', 'heard_on', 'paused_minute', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
