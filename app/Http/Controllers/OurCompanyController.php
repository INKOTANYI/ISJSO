<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OurCompanyController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $companies = OurCompany::select(['id', 'name', 'description', 'logo'])
                ->latest()
                ->get();

            return response()->json([
                'data' => $companies
            ]);
        }

        return view('admin.ourcompanies.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company = OurCompany::create($validated);

        return response()->json([
            'message' => 'Company created successfully',
            'company' => $company
        ]);
    }

    public function edit(OurCompany $ourcompany)
    {
        return response()->json($ourcompany);
    }

    public function update(Request $request, OurCompany $ourcompany)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($ourcompany->logo) {
                Storage::disk('public')->delete($ourcompany->logo);
            }
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $ourcompany->update($validated);

        return response()->json([
            'message' => 'Company updated successfully',
            'company' => $ourcompany
        ]);
    }

    public function destroy(OurCompany $ourcompany)
    {
        if ($ourcompany->logo) {
            Storage::disk('public')->delete($ourcompany->logo);
        }

        $ourcompany->delete();

        return response()->json([
            'message' => 'Company deleted successfully'
        ]);
    }
}
