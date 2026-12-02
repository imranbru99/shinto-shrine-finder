<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JinjaCard extends Model
{
    protected $table = 'jinja_cards';

    protected $fillable = ['shrine_name', 'kami_name', 'city_name', 'hours_text', 'checked_on', 'visited', 'note'];

    protected $casts = ['checked_on' => 'date', 'visited' => 'boolean'];
}
