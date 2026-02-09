<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class League extends Model
{
    use HasFactory;

    protected $table = 'leagues';

    protected $fillable = [
        'name',
        'country_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // League belongs to country
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    // League has many clubs
    public function clubs()
    {
        return $this->hasMany(Club::class, 'league_id');
    }
}
