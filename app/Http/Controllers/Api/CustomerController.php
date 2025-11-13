<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Filters\CustomerFilter;
use App\Models\Customer;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\Request;

// use Illuminate\Http\Client\Request;

class CustomerController extends Controller
{

    public function index(Request $request)
    {
        $filter = new CustomerFilter();
        $queryItems = $filter->transform($request);
        $includeInvoices = $request->query('includeInvoices');

        $customers = Customer::where($queryItems)->paginate();

        if ($includeInvoices) {
            $customers->load('invoices');
        }
        return CustomerResource::collection($customers->appends($request->query()));
    }

    public function store(StoreCustomerRequest $request)
    {
        $validated = $request->validated();
        return new CustomerResource(Customer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'type' => strtoupper($validated['type']),
            'state' => $validated['state'],
            'postal_code' => $validated['postalCode']
        ]));
    }

    public function show(Customer $customer, Request $request)
    {
        $includeInvoices = $request->query('includeInvoices');
        if ($includeInvoices) {
            $customer->load('invoices');
        }
        return new CustomerResource($customer);
    }


    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $validated = $request->validated();
        $customer->update([
            'name'        => $validated['name']        ?? $customer->name,
            'email'       => $validated['email']       ?? $customer->email,
            'city'        => $validated['city']        ?? $customer->city,
            'address'     => $validated['address']     ?? $customer->address,
            'type'        => strtoupper($validated['type'])        ?? $customer->type,
            'state'       => $validated['state']       ?? $customer->state,
            'postal_code' => $validated['postalCode']  ?? $customer->postal_code,
        ]);
        return new CustomerResource($customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return response()->json([
            'message' => 'Customer deleted successfully.'
        ], 200);
    }
}
