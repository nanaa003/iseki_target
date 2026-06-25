<?php

namespace App\Http\Controllers\Teams;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ScoreTarget;
use App\Models\ScoreImprovement;
use Illuminate\Http\Request;

class TeamScoreController extends Controller
{
    public function index()
    {
        $teamId = session('login_team_id');
        $categories = Category::all();

        $categoryData = [];
        foreach ($categories as $cat) {
            $targets = ScoreTarget::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', 2026)
                ->get()->keyBy('Month');

            $improvements = ScoreImprovement::where('Id_Team', $teamId)
                ->where('Id_Category', $cat->Id_Category)
                ->where('Year', 2026)
                ->get()->keyBy('Month');

            $categoryData[] = (object)[
                'id'           => $cat->Id_Category,
                'name'         => $cat->Name_Category,
                'targets'      => $targets,
                'improvements' => $improvements,
            ];
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('teams.score.index', compact('categoryData', 'months'));
    }

    public function store(Request $request)
    {
        $teamId = session('login_team_id');
        $categoryId = $request->category_id;
        $year = 2026;

        \Illuminate\Support\Facades\Log::info('Score Store Submitted', $request->all());

        foreach ($request->months ?? [] as $month => $values) {
            $targetVal = (isset($values['target']) && $values['target'] !== '') ? $values['target'] : null;
            $actualVal = (isset($values['actual']) && $values['actual'] !== '') ? $values['actual'] : null;

            $target = ScoreTarget::firstOrNew(
                ['Id_Team' => $teamId, 'Id_Category' => $categoryId, 'Year' => $year, 'Month' => $month]
            );
            $target->Target_Value = $targetVal;
            $target->save();

            $improvement = ScoreImprovement::firstOrNew(
                ['Id_Team' => $teamId, 'Id_Category' => $categoryId, 'Year' => $year, 'Month' => $month]
            );
            $improvement->Actual_Value = $actualVal;
            $improvement->save();
        }

        return redirect()->route('teams.score.index')
            ->with('success', 'Score berhasil disimpan.')
            ->with('active_tab', $categoryId);
    }
}
