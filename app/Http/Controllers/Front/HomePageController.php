<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use App\Models\Hero;

class HomePageController extends Controller
{
    public function index()
    {
        $hero = Hero::orderBy('created_at', 'desc')->first();
        $features = Feature::all();
        return view('front.home.index', compact('hero', 'features'));
    }
}
