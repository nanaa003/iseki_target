<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;

class AdminScoreImprovementController extends Controller
{
    public function index()
    {
        return view('admins.score-improvements.index');
    }
}
