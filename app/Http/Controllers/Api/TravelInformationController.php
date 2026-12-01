<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TravelInformation;

class TravelInformationController extends Controller
{
    public function index()
    {
        $travelInformation = TravelInformation::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($travelInformation);
    }

    public function show(int $id)
    {
        $travelInformation = TravelInformation::where('is_published', true)
            ->findOrFail($id);

        return response()->json($travelInformation);
    }
}
