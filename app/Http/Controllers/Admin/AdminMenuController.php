<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Canteen;
use Illuminate\Http\Request;

class AdminMenuController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $items = MenuItem::with('canteen')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $canteens = Canteen::where('active', true)->get();
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];
        return view('admin.menu.create', compact('canteens', 'cuisines'));
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'canteen_id' => 'required|exists:canteens,id',
            'cuisine' => 'required|in:Indian,Chinese,Mexican,Fast Food',
            'category' => 'required|string|max:100',
            'image' => 'nullable|url|max:500',
            'rating' => 'nullable|numeric|min:0|max:5',
            'available' => 'nullable|boolean',
            'featured' => 'nullable|boolean',
            'is_veg' => 'nullable|boolean',
        ]);
        $validated['available'] = $request->has('available');
        $validated['featured'] = $request->has('featured');
        $validated['is_veg'] = $request->has('is_veg');
        $validated['rating'] = $validated['rating'] ?? 4.0;
        MenuItem::create($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Menu item created successfully!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $item = MenuItem::findOrFail($id);
        $canteens = Canteen::where('active', true)->get();
        $cuisines = ['Indian', 'Chinese', 'Mexican', 'Fast Food'];
        return view('admin.menu.edit', compact('item', 'canteens', 'cuisines'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'canteen_id' => 'required|exists:canteens,id',
            'cuisine' => 'required|in:Indian,Chinese,Mexican,Fast Food',
            'category' => 'required|string|max:100',
            'image' => 'nullable|url|max:500',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);
        $validated['available'] = $request->has('available');
        $validated['featured'] = $request->has('featured');
        $validated['is_veg'] = $request->has('is_veg');
        MenuItem::findOrFail($id)->update($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated successfully!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        MenuItem::findOrFail($id)->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted.');
    }
}