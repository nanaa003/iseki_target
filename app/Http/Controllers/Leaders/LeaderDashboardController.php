<?php

namespace App\Http\Controllers\Leaders;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ScoreTarget;
use App\Models\ScoreImprovement;

class LeaderDashboardController extends Controller
{
    public function index()
    {
        $teamId = session('login_team_id');
        $categories = Category::all();
        $currentYear = date('Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $categoryData = [];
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

            $categoryData[] = (object)[
                'id'           => $cat->Id_Category,
                'name'         => $cat->Name_Category,
                'target_total' => $targetTotal ?: 0,
                'actual_total' => $actualTotal ?: 0,
                'targets'      => $targets,
                'improvements' => $improvements,
            ];
        }

        return view('leaders.dashboards.index', compact('categoryData', 'months'));
    }
}
