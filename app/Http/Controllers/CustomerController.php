<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
	{
		$customers = \App\Models\Customer::with('devices')
			->when($request->search, function ($query, $search) {
				$query->where('name', 'like', "%{$search}%");
			})
			->orderBy('name')
			->paginate(10)
			->withQueryString();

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

	public function destroy(\App\Models\Customer $customer)
	{
		\Illuminate\Support\Facades\Gate::authorize('delete-customer');
		if ($customer->devices()->exists()) {
			return back()->with('error', 'This customer still has devices. Remove or reassign them before deleting.');
		}

		$customer->delete();

		return redirect('/customers')->with('success', 'Customer deleted.');
	}
}
