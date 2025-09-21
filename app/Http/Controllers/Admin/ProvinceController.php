<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Province;

class ProvinceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin'); // keep your admin guard
    }

    public function index()
    {
        $provinces = Province::orderBy('name')->get();
        return view('admin.provinces.index', compact('provinces'));
    }

    public function create()
    {
        return view('admin.provinces.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:provinces,name',
        ]);

        Province::create(['name' => $request->name]);

        return redirect()->route('admin.provinces.index')
                         ->with('success', 'Province created successfully.');
    }

    public function edit(Province $province)
    {
        return view('admin.provinces.edit', compact('province'));
    }

    public function update(Request $request, Province $province)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:provinces,name,' . $province->id,
        ]);

        $province->update(['name' => $request->name]);

        return redirect()->route('admin.provinces.index')
                         ->with('success', 'Province updated successfully.');
    }

    public function destroy(Province $province)
    {
        // Be careful: provinces could be referenced by other tables.
        // If you want to prevent deleting provinces used by districts, you can check and stop deletion.
        if ($province->districts()->exists()) {
            return redirect()->route('admin.provinces.index')
                             ->with('error', 'Cannot delete province while it has districts.');
        }

        $province->delete();

        return redirect()->route('admin.provinces.index')
                         ->with('success', 'Province deleted successfully.');
    }
}
