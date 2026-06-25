<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TypeUser;
use App\Models\Team;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with(['typeUser', 'team'])->orderBy('Id_User', 'desc')->get();
        $typeUsers = TypeUser::all();
        $teams = Team::all();
        return view('admins.users.index', compact('users', 'typeUsers', 'teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Name_User' => 'required|max:55',
            'Username_User' => 'required|max:55|unique:users,Username_User',
            'Password_User' => 'required|max:55',
            'Id_Type_User' => 'required|exists:type_users,Id_Type_User',
            'Id_Team' => 'nullable|exists:teams,Id_Team',
        ]);

        User::create($request->only(['Name_User', 'Username_User', 'Password_User', 'Id_Type_User', 'Id_Team']));

        return redirect()->route('admins.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'Name_User' => 'required|max:55',
            'Username_User' => 'required|max:55|unique:users,Username_User,' . $id . ',Id_User',
            'Id_Type_User' => 'required|exists:type_users,Id_Type_User',
            'Id_Team' => 'nullable|exists:teams,Id_Team',
        ];

        if ($request->filled('Password_User')) {
            $rules['Password_User'] = 'max:55';
        }

        $request->validate($rules);

        $data = $request->only(['Name_User', 'Username_User', 'Id_Type_User', 'Id_Team']);
        if ($request->filled('Password_User')) {
            $data['Password_User'] = $request->Password_User;
        }

        $user->update($data);

        return redirect()->route('admins.users.index')->with('success', 'User berhasil diubah.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admins.users.index')->with('success', 'User berhasil dihapus.');
    }
}
