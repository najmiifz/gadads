<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Asset::where('tipe','Kendaraan')->get();
        return view('vehicles.index', compact('vehicles'));
    }
}
