<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'Id_User';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'Name_User',
        'Username_User',
        'Password_User',
        'Id_Type_User',
        'Id_Team',
    ];

    // Password disimpan plain (sama seperti iseki_fisrol)
    // Tidak pakai hashing

    public function typeUser()
    {
        return $this->belongsTo(TypeUser::class, 'Id_Type_User', 'Id_Type_User');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Id_Team', 'Id_Team');
    }
}
