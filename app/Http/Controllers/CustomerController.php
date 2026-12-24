<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
	{
		$customers = \App\Models\Customer::with('devices')->get();

		return view('customers', ['customers' => $customers]);
	}

	public function show(\App\Models\Customer $customer)
	{
		return view('customer-show', ['customer' => $customer]);
	}
}
