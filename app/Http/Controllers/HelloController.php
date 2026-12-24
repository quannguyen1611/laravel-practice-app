<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function show($name = 'stranger') {
		return view ('hello', ['name' => $name]);
	}

	public function devices()
	{
		$devices = \App\Models\Device::all();

		return view('devices', ['devices' => $devices]);
	}
}
