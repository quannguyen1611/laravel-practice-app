<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;

class CustomerController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
	{
		$customers = \App\Models\Customer::with('devices')
			->when($request->search, function ($query, $search) {
				$query->where('name', 'like', "%{$search}%");
			})
			->orderBy('id')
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

	public function store(CustomerRequest $request)
	{
		$customer = \App\Models\Customer::create($request->validated());

		\App\Events\CustomerCreated::dispatch($customer);

		return redirect('/customers');
	}

	public function edit(\App\Models\Customer $customer)
	{
		return view('customer-edit', ['customer' => $customer]);
	}

	public function update(CustomerRequest $request, \App\Models\Customer $customer)
	{
		$customer->update($request->validated());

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

	public function report(\App\Models\Customer $customer)
	{
		\App\Jobs\GenerateCustomerReport::dispatch($customer);

		return back()->with('success', 'Report is being generated in the background.');
	}
}
