<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Coaches assigned to this team
     * (Users with role = local_coach)
     */
    public function coaches()
    {
        return $this->belongsToMany(
            User::class,
            'coach_team',
            'team_id',
            'coach_id'
        );
    }

    /**
     * Players belonging to this team
     */
    public function players()
    {
        return $this->hasMany(Player::class);
    }
}
