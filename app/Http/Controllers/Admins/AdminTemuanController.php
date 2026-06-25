<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;

class AdminTemuanController extends Controller
{
    public function index()
    {
        return view('admins.temuans.index');
    }
}
