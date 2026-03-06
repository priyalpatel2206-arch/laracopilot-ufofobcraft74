<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Canteen;
use App\Models\Offer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredItems = MenuItem::where('featured', true)->where('available', true)->take(8)->get();
        $canteens = Canteen::where('active', true)->get();
        $offers = Offer::where('active', true)->take(3)->get();
        $popularItems = MenuItem::where('available', true)->orderBy('rating', 'desc')->take(6)->get();

        return view('home', compact('featuredItems', 'canteens', 'offers', 'popularItems'));
    }
}