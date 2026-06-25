<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Division;
use App\Models\Team;
use App\Models\ScoreTarget;
use App\Models\ScoreImprovement;
use App\Models\Temuan;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $totalDivisions = Division::count();
        $totalTeams = Team::count();
        $totalTemuans = Temuan::count();
        $currentYear = date('Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $categoryData = [];
        foreach ($categories as $cat) {
            $targetTotal = ScoreTarget::where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->sum('Target_Value');

            $actualTotal = ScoreImprovement::where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->sum('Actual_Value');

            $targets = ScoreTarget::where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->selectRaw('Month, SUM(Target_Value) as Target_Value, SUM(Actual_Value) as Actual_Value')
                ->groupBy('Month')
                ->get()->keyBy('Month');

            $improvements = ScoreImprovement::where('Id_Category', $cat->Id_Category)
                ->where('Year', $currentYear)
                ->selectRaw('Month, SUM(Target_Value) as Target_Value, SUM(Actual_Value) as Actual_Value')
                ->groupBy('Month')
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

        return view('admins.dashboards.index', compact(
            'categoryData',
            'months',
            'totalDivisions',
            'totalTeams',
            'totalTemuans'
        ));
    }
}
