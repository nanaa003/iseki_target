<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Temuan extends Model
{
    protected $table = 'temuans';
    protected $primaryKey = 'Id_Temuan';

    protected $fillable = [
        'Desc_Temuan',
        'Path_Photo_Temuan_1',
        'Path_Photo_Temuan_2',
        'NIK_Penemu',
        'Date_Temuan',
        'Status',
        'Desc_Improvement',
        'Path_Photo_Improvement_1',
        'Path_Photo_Improvement_2',
        'NIK_PIC_Proses',
        'Date_Improvement',
        'Id_Category',
        'Id_Team',
    ];

    protected function casts(): array
    {
        return [
            'Date_Temuan' => 'date',
            'Date_Improvement' => 'date',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'Id_Category');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Id_Team');
    }
}
