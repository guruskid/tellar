<?php

namespace App\Http\Controllers;

use App\Models\Electricity;

use Illuminate\Http\Request;

class electricityController extends Controller
{
    // ElectricityController.php
    public function electvent(Request $request)
    {
        $serviceId = $request->input('service_id');
        $meternumber = $request->input('meternumber');

        // Assuming you have a function or logic to fetch the electricity vent details
        $vent = electricity_vent($serviceId, $meternumber);

        if ($vent) {
            return response()->json([
                'success' => true,
                'data' => $vent
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid meter number or service ID'
            ]);
        }
    }
}
