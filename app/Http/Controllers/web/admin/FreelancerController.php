<?php


namespace App\Http\Controllers\Web\admin;

use App\Http\Controllers\Controller;
use App\Models\Freelancer;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index()
    {
        $freelancers = \App\Models\Freelancer::with('location')
            ->orderBy('id', 'desc')
            ->paginate(10); // 👈 paginate, not get()

        return view('admin.freelancer.index', compact('freelancers'));
    }
}
