<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Canteen;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('canteen')->where('available', true)->orderBy('rating', 'desc')->paginate(12);
        $canteens = Canteen::where('active', true)->get();
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];

        return view('menu.index', compact('items', 'canteens', 'cuisines'));
    }

    public function orderFood()
    {
        $items = MenuItem::with('canteen')->where('available', true)->orderBy('rating', 'desc')->get();
        $canteens = Canteen::where('active', true)->get();
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];

        return view('menu.order', compact('items', 'canteens', 'cuisines'));
    }

    public function byCuisine($cuisine)
    {
        $items = MenuItem::with('canteen')
            ->where('cuisine', $cuisine)
            ->where('available', true)
            ->orderBy('rating', 'desc')
            ->paginate(12);
        $canteens = Canteen::where('active', true)->get();
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];

        return view('menu.cuisine', compact('items', 'cuisine', 'canteens', 'cuisines'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $items = MenuItem::with('canteen')
            ->where('available', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('cuisine', 'like', "%{$query}%");
            })
            ->paginate(12);
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];

        return view('menu.search', compact('items', 'query', 'cuisines'));
    }
}