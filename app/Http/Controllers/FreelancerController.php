<?php

namespace App\Http\Controllers;

use App\Models\Freelancer;

class FreelancerController extends Controller
{
    public function index()
    {
        $freelancers = Freelancer::all();
        return view('freelancer.index', compact('freelancers'));
    }
}
