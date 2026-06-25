<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamAuthController extends Controller
{
    public function index()
    {
        if (session()->has('login_id') && session('login_type') == 3) {
            return redirect()->route('teams.dashboard.index');
        }
        return view('teams.auths.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Name_Team' => 'required',
            'Password_Team' => 'required',
        ]);

        $team = Team::where('Name_Team', $request->Name_Team)
            ->where('Password_Team', $request->Password_Team)
            ->first();

        if (!$team) {
            return back()->withErrors(['loginError' => 'Nama team atau password salah']);
        }

        session([
            'login_id'       => $team->Id_Team,
            'login_name'     => $team->Name_Team,
            'login_type'     => 3,
            'login_team_id'  => $team->Id_Team,
        ]);

        return redirect()->route('teams.dashboard.index');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('teams.login')->with('success', 'Berhasil logout.');
    }
}
