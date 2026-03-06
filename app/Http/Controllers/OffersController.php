<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OffersController extends Controller
{
    public function index()
    {
        $offers = Offer::where('active', true)->orderBy('created_at', 'desc')->get();
        return view('offers.index', compact('offers'));
    }
}