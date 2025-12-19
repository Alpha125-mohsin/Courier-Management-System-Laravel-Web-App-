<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', "%{$request->city}%");
        }
        
        $customers = $query->latest()->paginate(20);
        
        return view('admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = Customer::with(['sentCouriers', 'receivedCouriers'])->findOrFail($id);
        
        $sentCouriers = $customer->sentCouriers()
            ->with(['receiver', 'agent.user'])
            ->latest()
            ->paginate(10, ['*'], 'sent_page');
            
        $receivedCouriers = $customer->receivedCouriers()
            ->with(['sender', 'agent.user'])
            ->latest()
            ->paginate(10, ['*'], 'received_page');
        
        return view('admin.customers.show', compact('customer', 'sentCouriers', 'receivedCouriers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'required|string|max:20|unique:customers,phone',
            'alternate_phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'type' => 'required|in:sender,receiver,both',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $customer = Customer::create([
            'customer_code' => $this->generateCustomerCode(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'alternate_phone' => $request->alternate_phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country ?? 'Pakistan',
            'type' => $request->type,
        ]);

        return redirect()->route('admin.customers.show', $customer->id)
            ->with('success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'alternate_phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'type' => 'required|in:sender,receiver,both',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $customer->update($request->all());

        return redirect()->route('admin.customers.show', $customer->id)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        
        // Check if customer has any couriers
        if ($customer->sentCouriers()->count() > 0 || $customer->receivedCouriers()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete customer with existing courier records.');
        }
        
        $customer->delete();
        
        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    private function generateCustomerCode()
    {
        $lastCustomer = Customer::latest()->first();
        $number = $lastCustomer ? intval(substr($lastCustomer->customer_code, 3)) + 1 : 1;
        return 'CUS' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}