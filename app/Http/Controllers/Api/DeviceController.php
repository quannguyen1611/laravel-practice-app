<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
	{
		return \App\Models\Device::with('customer')->get();
	}

	public function show(\App\Models\Device $device)
	{
		return $device->load('customer');
	}
}
