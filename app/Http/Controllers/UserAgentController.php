<?php

namespace App\Http\Controllers;

use App\Models\UserAgent;

class UserAgentController extends Controller
{
    public function index()
    {
        $useragents = UserAgent::all();
        return view('useragent.index', compact('useragents'));
    }
}
