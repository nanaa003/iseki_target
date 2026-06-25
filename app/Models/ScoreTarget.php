<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreTarget extends Model
{
    protected $table = 'score_target';
    protected $primaryKey = 'Id_Score_Target';

    protected $fillable = [
        'Target_Value',
        'Actual_Value',
        'Id_Category',
        'Year',
        'Month',
        'Id_Team',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'Id_Category');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Id_Team');
    }
}
