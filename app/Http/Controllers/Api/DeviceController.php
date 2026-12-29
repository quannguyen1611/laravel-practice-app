<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\DeviceResource;

class DeviceController extends Controller
{
    public function index()
	{
		return DeviceResource::collection(\App\Models\Device::with('customer')->get());
	}

	public function show(\App\Models\Device $device)
	{
		return new DeviceResource($device->load('customer'));
	}
}
