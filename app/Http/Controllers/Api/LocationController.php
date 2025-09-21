<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;

class LocationController extends Controller
{
    public function provinces()
    {
        return response()->json(Province::select('id', 'name')->get());
    }

    public function districts($province_id)
    {
        return response()->json(District::where('province_id', $province_id)->select('id', 'name')->get());
    }

    public function sectors($district_id)
    {
        return response()->json(Sector::where('district_id', $district_id)->select('id', 'name')->get());
    }
}
