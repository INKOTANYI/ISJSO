<?php

namespace App\Http\Controllers;

use App\Models\UserInformation;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserInformationController extends Controller
{
    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        $userInfo = $user->information;

        $provinces   = Province::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $districts = collect();
        $sectors   = collect();

        if ($userInfo && $userInfo->province_id) {
            $districts = District::where('province_id', $userInfo->province_id)
                ->orderBy('name')
                ->get();
        }

        if ($userInfo && $userInfo->district_id) {
            $sectors = Sector::where('district_id', $userInfo->district_id)
                ->orderBy('name')
                ->get();
        }

        return view('user.edit_profile', compact(
            'user',
            'userInfo',
            'provinces',
            'districts',
            'sectors',
            'departments'
        ));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        // validate manually so we can catch AJAX errors
        $validator = Validator::make($request->all(), [
            'fname'                 => 'required|string|max:255',
            'lname'                 => 'required|string|max:255',
            'address'               => 'nullable|string|max:1000',
            'gender'                => 'nullable|in:male,female,other',
            'date_of_birth'         => 'nullable|date',
            'province_id'           => 'nullable|exists:provinces,id',
            'district_id'           => 'nullable|exists:districts,id',
            'sector_id'             => 'nullable|exists:sectors,id',
            'department_id'         => 'nullable|exists:departments,id',
            'graduation_date'       => 'nullable|date',
            'experience_years'      => 'nullable|integer|min:0',

            'cv_path'               => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'degree_path'           => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'nida_or_passport_path' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'profile_picture'       => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'errors' => $validator->errors(),
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $userInfo = $user->information;

        // collect all form data
        $data = $request->only([
            'fname',
            'lname',
            'address',
            'gender',
            'date_of_birth',
            'province_id',
            'district_id',
            'sector_id',
            'department_id',
            'graduation_date',
            'experience_years',
        ]);

        $data['user_id'] = $user->id;

        // handle file uploads (docs)
        foreach (['cv_path', 'degree_path', 'nida_or_passport_path'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store('documents', 'public');
            }
        }

        // profile picture stored in users table
        if ($request->hasFile('profile_picture')) {
            $profilePath = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $profilePath;
            $user->save();
        }

        // create or update user info
        UserInformation::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => '✅ Profile updated successfully']);
        }

        return redirect()->route('user.dashboard')->with('success', 'Profile updated successfully!');
    }
}
