<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RifaMember extends Model
{
    use SoftDeletes;

    protected $connection = 'db_rifa';
    protected $table = 'employees';

    protected $fillable = [
        'nik',
        'nama',
        'team',
        'division_id',
    ];
}
