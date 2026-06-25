<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'Id_Category';

    protected $fillable = [
        'Name_Category',
    ];

    public function scoreTargets()
    {
        return $this->hasMany(ScoreTarget::class, 'Id_Category');
    }

    public function scoreImprovements()
    {
        return $this->hasMany(ScoreImprovement::class, 'Id_Category');
    }

    public function temuans()
    {
        return $this->hasMany(Temuan::class, 'Id_Category');
    }
}
