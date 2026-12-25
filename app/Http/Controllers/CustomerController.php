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

	public function create()
	{
		return view('customer-create');
	}

	public function store(\Illuminate\Http\Request $request)
	{
		$data = $request->validate([
			'name' => 'required|string|max:100',
		]);

		\App\Models\Customer::create($data);

		return redirect('/customers');
	}

	public function edit(\App\Models\Customer $customer)
	{
		return view('customer-edit', ['customer' => $customer]);
	}

	public function update(\Illuminate\Http\Request $request, \App\Models\Customer $customer)
	{
		$data = $request->validate([
			'name' => 'required|string|max:100',
		]);

		$customer->update($data);

		return redirect('/customers/' . $customer->id);
	}
}
