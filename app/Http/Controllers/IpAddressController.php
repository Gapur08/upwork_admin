<?php

namespace App\Http\Controllers;

use App\Models\IpAddress;

class IpAddressController extends Controller
{
    public function index()
    {
        $ipaddresses = IpAddress::all();
        return view('ipaddress.index', compact('ipaddresses'));
    }
}
