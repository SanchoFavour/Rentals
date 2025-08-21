<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\region;
use App\Models\country;
use App\Http\Resources\RegionResource;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $countryId = $request->input('country_id');
        $query = region::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($countryId) {
            $query->where('country_id', $countryId);
        }
        return RegionResource::collection($query->get());
    }
}
