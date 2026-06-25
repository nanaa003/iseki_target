<?php

namespace App\Http\Controllers\Leaders;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ScoreImprovement;
use Illuminate\Http\Request;

class LeaderScoreImprovementController extends Controller
{
    public function index()
    {
        $teamId = session('login_team_id');
        $categories = Category::all();
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $categoryData = [];
        foreach ($categories as $cat) {
            $improvements = ScoreImprovement::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', 2026)
                ->get()->keyBy('Month');
            $categoryData[] = (object)[
                'id'           => $cat->Id_Category,
                'name'         => $cat->Name_Category,
                'improvements' => $improvements,
            ];
        }

        return view('leaders.score-improvements.index', compact('categoryData', 'months'));
    }

    public function store(Request $request)
    {
        $teamId = session('login_team_id');
        $categoryId = $request->category_id;
        $year = 2026;

        foreach ($request->months ?? [] as $month => $values) {
            $targetVal = (isset($values['target']) && $values['target'] !== '') ? $values['target'] : null;
            $actualVal = (isset($values['actual']) && $values['actual'] !== '') ? $values['actual'] : null;

            $data = ['Id_Team' => $teamId, 'Id_Category' => $categoryId, 'Year' => $year, 'Month' => $month];

            ScoreImprovement::updateOrCreate(
                $data,
                ['Target_Value' => $targetVal, 'Actual_Value' => $actualVal]
            );
        }

        return redirect()->route('leaders.score-improvements.index')->with('success', 'Score Improvement berhasil disimpan.');
    }
}
