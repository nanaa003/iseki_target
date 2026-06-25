<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;

class AdminDivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::orderBy('Id_Division', 'desc')->get();
        return view('admins.divisions.index', compact('divisions'));
    }

    public function store(Request $request)
    {
        $request->validate(['Name_Division' => 'required|max:100']);

        Division::create(['Name_Division' => $request->Name_Division]);

        return redirect()->route('admins.divisions.index')->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['Name_Division' => 'required|max:100']);

        $division = Division::findOrFail($id);
        $division->update(['Name_Division' => $request->Name_Division]);

        return redirect()->route('admins.divisions.index')->with('success', 'Divisi berhasil diubah.');
    }

    public function destroy($id)
    {
        Division::findOrFail($id)->delete();

        return redirect()->route('admins.divisions.index')->with('success', 'Divisi berhasil dihapus.');
    }
}
