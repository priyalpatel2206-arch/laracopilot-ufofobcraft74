<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CanteenController extends Controller
{
    public function index()
    {
        $canteens = Canteen::with('menuItems')->where('active', true)->get();
        return view('canteens.index', compact('canteens'));
    }

    public function show($slug)
    {
        $canteen = Canteen::where('slug', $slug)->where('active', true)->firstOrFail();
        $items = MenuItem::where('canteen_id', $canteen->id)->where('available', true)->orderBy('rating', 'desc')->get();
        $cuisines = $items->pluck('cuisine')->unique();

        return view('canteens.show', compact('canteen', 'items', 'cuisines'));
    }
}