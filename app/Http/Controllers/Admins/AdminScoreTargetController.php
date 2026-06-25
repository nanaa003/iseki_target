<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;

class AdminScoreTargetController extends Controller
{
    public function index()
    {
        return view('admins.score-target.index');
    }
}
