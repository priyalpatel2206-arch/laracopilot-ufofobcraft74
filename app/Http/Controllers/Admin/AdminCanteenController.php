<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCanteenController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $canteens = Canteen::withCount('menuItems')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.canteens.index', compact('canteens'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        return view('admin.canteens.create');
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|url|max:500',
            'opening_hours' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $validated['active'] = $request->has('active');
        Canteen::create($validated);
        return redirect()->route('admin.canteens.index')->with('success', 'Canteen created successfully!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $canteen = Canteen::findOrFail($id);
        return view('admin.canteens.edit', compact('canteen'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|url|max:500',
            'opening_hours' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $validated['active'] = $request->has('active');
        Canteen::findOrFail($id)->update($validated);
        return redirect()->route('admin.canteens.index')->with('success', 'Canteen updated successfully!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        Canteen::findOrFail($id)->delete();
        return redirect()->route('admin.canteens.index')->with('success', 'Canteen deleted.');
    }
}