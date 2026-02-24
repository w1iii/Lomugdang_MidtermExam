<?php

namespace App\Http\Controllers;

use App\Models\Feature;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::all();

        return view('features.index', compact('features'));
    }
}
