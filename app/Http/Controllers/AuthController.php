<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        // Jika sudah login, arahkan ke dashboard sesuai tipe
        if (session()->has('login_id')) {
            if (session('login_type') == 1) {
                return redirect()->route('admins.dashboard.index');
            } elseif (session('login_type') == 2) {
                return redirect()->route('leaders.dashboard.index');
            }
        }

        return view('auths.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Username_User' => 'required',
            'Password_User' => 'required',
        ]);

        $user = User::where('Username_User', $request->Username_User)
            ->where('Password_User', $request->Password_User)
            ->first();

        if (!$user) {
            return back()->withErrors(['loginError' => 'Username atau password salah']);
        }

        session([
            'login_id'       => $user->Id_User,
            'login_name'     => $user->Name_User,
            'login_type'     => $user->Id_Type_User,
            'login_team_id'  => $user->Id_Team,
        ]);

        if ($user->Id_Type_User == 1) {
            return redirect()->route('admins.dashboard.index');
        } elseif ($user->Id_Type_User == 2) {
            return redirect()->route('leaders.dashboard.index');
        }

        // Fallback jika type tidak dikenali
        session()->flush();
        return back()->withErrors(['loginError' => 'Tipe akun tidak dikenali']);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
