<?php

namespace App\Http\Controllers;

use App\Models\Verification;

class VerificationController extends Controller
{
    public function index()
    {
        $verifications = Verification::all();
        return view('verification.index', compact('verifications'));
    }
}
