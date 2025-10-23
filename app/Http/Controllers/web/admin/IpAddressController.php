<?php


namespace App\Http\Controllers\Web\admin;

use App\Http\Controllers\Controller;

use App\Models\IpAddress;
use Illuminate\Http\Request;

class IpAddressController extends Controller
{
    public function index()
    {
        $ip_Addresses = IpAddress::orderBy('id', 'desc')
            ->get();

        return view(view: 'admin.ipAddress.index')->with([
            'ip_Addresses' => $ip_Addresses,
        ]);
    }
}
