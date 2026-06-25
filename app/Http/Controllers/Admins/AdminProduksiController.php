<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Division;
use App\Models\ScoreTarget;
use App\Models\ScoreImprovement;
use App\Models\Temuan;
use Illuminate\Support\Facades\DB;

class AdminProduksiController extends Controller
{
    public function index()
    {
        $divisions = Division::all();
        $categories = Category::all();
        $currentYear = date('Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $divisionData = [];
        foreach ($divisions as $div) {
            $teamIds = $div->teams->pluck('Id_Team');
            $catData = [];
            foreach ($categories as $cat) {
                $targetTotal = ScoreTarget::whereHas('team', function ($q) use ($div) {
                    $q->where('Id_Division', $div->Id_Division);
                })->where('Id_Category', $cat->Id_Category)->where('Year', $currentYear)->sum('Target_Value');

                $actualTotal = ScoreImprovement::whereHas('team', function ($q) use ($div) {
                    $q->where('Id_Division', $div->Id_Division);
                })->where('Id_Category', $cat->Id_Category)->where('Year', $currentYear)->sum('Actual_Value');

                $targets = $teamIds->isNotEmpty()
                    ? ScoreTarget::whereIn('Id_Team', $teamIds)
                        ->where('Id_Category', $cat->Id_Category)
                        ->where('Year', $currentYear)
                        ->selectRaw('Month, SUM(Target_Value) as Target_Value, SUM(Actual_Value) as Actual_Value')
                        ->groupBy('Month')
                        ->get()->keyBy('Month')
                    : collect();

                $improvements = $teamIds->isNotEmpty()
                    ? ScoreImprovement::whereIn('Id_Team', $teamIds)
                        ->where('Id_Category', $cat->Id_Category)
                        ->where('Year', $currentYear)
                        ->selectRaw('Month, SUM(Target_Value) as Target_Value, SUM(Actual_Value) as Actual_Value')
                        ->groupBy('Month')
                        ->get()->keyBy('Month')
                    : collect();

                $catData[] = (object)[
                    'name' => $cat->Name_Category,
                    'target_total' => $targetTotal ?: 0,
                    'actual_total' => $actualTotal ?: 0,
                    'targets' => $targets,
                    'improvements' => $improvements,
                ];
            }
            $divisionData[] = (object)[
                'id'   => $div->Id_Division,
                'name' => $div->Name_Division,
                'categories' => $catData,
            ];
        }

        return view('admins.produksi.index', compact('divisions', 'divisionData', 'categories', 'months'));
    }

    public function show($divisionId)
    {
        $division = Division::findOrFail($divisionId);
        $teams = $division->teams;
        $categories = Category::all();
        $currentYear = date('Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $teamData = [];
        foreach ($teams as $team) {
            $catData = [];
            foreach ($categories as $cat) {
                $targetTotal = ScoreTarget::where('Id_Team', $team->Id_Team)
                    ->where('Id_Category', $cat->Id_Category)->where('Year', $currentYear)->sum('Target_Value');

                $actualTotal = ScoreImprovement::where('Id_Team', $team->Id_Team)
                    ->where('Id_Category', $cat->Id_Category)->where('Year', $currentYear)->sum('Actual_Value');

                $targets = ScoreTarget::where('Id_Team', $team->Id_Team)
                    ->where('Id_Category', $cat->Id_Category)
                    ->where('Year', $currentYear)
                    ->get()->keyBy('Month');

                $improvements = ScoreImprovement::where('Id_Team', $team->Id_Team)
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

            $temuans = Temuan::where('Id_Team', $team->Id_Team)->get();

            $teamData[] = (object)[
                'id'      => $team->Id_Team,
                'name'    => $team->Name_Team,
                'categories' => $catData,
                'temuans' => $temuans,
            ];
        }

        return view('admins.produksi.show', compact('division', 'teams', 'teamData', 'categories', 'months'));
    }
}
