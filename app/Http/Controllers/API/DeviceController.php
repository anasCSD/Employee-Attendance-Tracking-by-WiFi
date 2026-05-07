<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    public function store(Request $request)
    {
        $device = Device::create([
            'employee_id' => $request->employee_id,
            'mac_address' => $request->mac_address,
            'device_name' => $request->device_name
        ]);

        return response()->json([
            'message' => 'Device registered successfully',
            'data' => $device
        ]);
    }
}