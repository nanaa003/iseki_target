<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $table = 'divisions';
    protected $primaryKey = 'Id_Division';

    protected $fillable = [
        'Name_Division',
    ];

    public function teams()
    {
        return $this->hasMany(Team::class, 'Id_Division');
    }
}
