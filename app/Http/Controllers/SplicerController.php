<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class SplicerController extends Controller
{
    public function index()
    {
        $splicers = Asset::where('tipe','Splicer')->get();
        return view('splicers.index', compact('splicers'));
    }
}
