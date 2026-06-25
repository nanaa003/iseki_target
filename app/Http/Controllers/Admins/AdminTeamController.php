<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Division;
use Illuminate\Http\Request;

class AdminTeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('division')->orderBy('Id_Team', 'desc')->get();
        $divisions = Division::all();
        return view('admins.teams.index', compact('teams', 'divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Name_Team' => 'required|max:100',
            'Id_Division' => 'required|exists:divisions,Id_Division',
        ]);

        Team::create([
            'Name_Team' => $request->Name_Team,
            'Id_Division' => $request->Id_Division,
        ]);

        return redirect()->route('admins.teams.index')->with('success', 'Team berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Name_Team' => 'required|max:100',
            'Id_Division' => 'required|exists:divisions,Id_Division',
        ]);

        $team = Team::findOrFail($id);
        $team->update([
            'Name_Team' => $request->Name_Team,
            'Id_Division' => $request->Id_Division,
        ]);

        return redirect()->route('admins.teams.index')->with('success', 'Team berhasil diubah.');
    }

    public function destroy($id)
    {
        Team::findOrFail($id)->delete();

        return redirect()->route('admins.teams.index')->with('success', 'Team berhasil dihapus.');
    }
}
