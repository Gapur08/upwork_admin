<?php

namespace App\Http\Controllers;

use App\Models\AuthAttempt;

class AuthAttemptController
{
    public function index()
    {
        $authattempts = AuthAttempt::all();
        return view('authattempt.index', compact('authattempts'));
    }

}
