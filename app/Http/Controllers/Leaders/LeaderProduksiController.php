<?php

namespace App\Http\Controllers\Leaders;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Category;
use App\Models\ScoreTarget;
use App\Models\ScoreImprovement;
use App\Models\Temuan;

class LeaderProduksiController extends Controller
{
    public function index()
    {
        $teamId = session('login_team_id');
        $team = Team::findOrFail($teamId);
        $categories = Category::all();
        $currentYear = date('Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $catData = [];
        foreach ($categories as $cat) {
            $targetTotal = ScoreTarget::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->sum('Target_Value');

            $actualTotal = ScoreImprovement::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->sum('Actual_Value');

            $targets = ScoreTarget::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->get()->keyBy('Month');

            $improvements = ScoreImprovement::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->get()->keyBy('Month');

            $catData[] = (object)[
                'name' => $cat->Name_Category,
                'target_total' => $targetTotal ?: 0,
                'actual_total' => $actualTotal ?: 0,
                'targets' => $targets,
                'improvements' => $improvements,
            ];
        }

        $temuans = Temuan::where('Id_Team', $teamId)->get();

        return view('leaders.produksi.index', compact('team', 'catData', 'temuans', 'months', 'categories'));
    }
}
