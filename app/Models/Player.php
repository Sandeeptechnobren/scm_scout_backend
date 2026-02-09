<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'team_id',
        'league_id',
        'category_id',
        'created_by_user_id',
    ];

    // DATA relations only
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // audit only (NOT identity)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
