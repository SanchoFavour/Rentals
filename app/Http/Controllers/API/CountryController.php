<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\country;
use Illuminate\Http\Request;
use App\Http\Resources\CountryResource;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // return CountryResource::collection(country::all());
        $search = $request->input('search');
        $query = country::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        return CountryResource::collection($query->get());
    }
}
