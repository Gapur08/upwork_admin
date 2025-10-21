<?php

namespace App\Http\Controllers;

use App\Models\Proposal;

class ProposalController extends Controller
{
    public function index()
    {
        $proposals = Proposal::all();
        return view('proposal.index', compact('proposals'));
    }
}
