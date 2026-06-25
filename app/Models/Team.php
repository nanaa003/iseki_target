<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'teams';
    protected $primaryKey = 'Id_Team';

    protected $fillable = [
        'Name_Team',
        'Password_Team',
        'Id_Division',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class, 'Id_Division');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'Id_Team');
    }

    public function scoreTargets()
    {
        return $this->hasMany(ScoreTarget::class, 'Id_Team');
    }

    public function scoreImprovements()
    {
        return $this->hasMany(ScoreImprovement::class, 'Id_Team');
    }

    public function temuans()
    {
        return $this->hasMany(Temuan::class, 'Id_Team');
    }
}
