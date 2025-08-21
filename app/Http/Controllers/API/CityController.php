<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\city;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');
    $region_id = $request->query('region_id');
    $query = city::query();

    if ($search) {
        $query->where('name', 'LIKE', '%' . $search . '%');
    }
    if ($region_id) {
        $query->where('region_id', $region_id);
    }

    return CityResource::collection($query->get());
}

}
