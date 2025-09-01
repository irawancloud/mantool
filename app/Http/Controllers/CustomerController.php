<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:50',
            'customer_address' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_email' => 'required|string|email|max:50|unique:customers',
            'customer_contact' => 'nullable|string|max:50',
            'is_active' => 'nullable|in:Active,Inactive',
        ]);

        $customer = Customer::create([
            'customer_name' => $request->customer_name,
            'customer_address' => $request->customer_address,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'customer_contact' => $request->customer_contact,
            'is_active' => $request->is_active ?? 'Active',
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully with ID: ' . $customer->customer_id);
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'customer_name' => 'required|string|max:50',
            'customer_address' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_email' => ['required', 'string', 'email', 'max:50', Rule::unique('customers')->ignore($customer->id)],
            'customer_contact' => 'nullable|string|max:50',
            'is_active' => 'nullable|in:Active,Inactive',
        ]);

        $customer->update([
            'customer_name' => $request->customer_name,
            'customer_address' => $request->customer_address,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'customer_contact' => $request->customer_contact,
            'is_active' => $request->is_active ?? $customer->is_active,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}