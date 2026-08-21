<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $customers = Customer::where('vendor_id', $vendorId)
            ->when($request->filled('search'), fn ($query) => $query->search($request->string('search')->toString()))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();
        return view('vendor.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('vendor.customers.create');
    }

    public function store(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->where(fn ($query) => $query->where('vendor_id', $vendorId)),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $customer = Customer::create([
            ...$validated,
            'vendor_id' => $vendorId,
            'total_orders' => 0,
            'total_spent' => 0,
        ]);

        return redirect()->route('vendor.customers.show', $customer)
            ->with('success', 'Client ajouté avec succès.');
    }

    public function edit(Customer $customer)
    {
        $this->authorizeVendor($customer);
        return view('vendor.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorizeVendor($customer);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $customer->update($validated);

        return redirect()->route('vendor.customers.show', $customer)
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function show(Customer $customer)
    {
        $this->authorizeVendor($customer);
        $customer->load(['orders' => fn ($query) => $query->latest()->take(10)]);
        return view('vendor.customers.show', compact('customer'));
    }

    public function destroy(Customer $customer)
    {
        $this->authorizeVendor($customer);
        $customer->delete();
        return redirect()->route('vendor.customers.index')
            ->with('success', 'Client supprimé avec succès.');
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');
        $vendorId = Auth::user()->vendor_id;

        $customers = Customer::where('vendor_id', $vendorId)
            ->get()
            ->map(function ($customer) {
                return [
                    'first_name' => $customer->first_name,
                    'last_name' => $customer->last_name,
                    'email' => $customer->email ?? 'N/A',
                    'phone' => $customer->phone ?? 'N/A',
                    'city' => $customer->city ?? 'N/A',
                    'total_orders' => $customer->total_orders,
                    'total_spent' => $customer->total_spent,
                ];
            });

        return $this->exportData($customers, [
            'first_name' => 'Prénom',
            'last_name' => 'Nom',
            'email' => 'Email',
            'phone' => 'Téléphone',
            'city' => 'Ville',
            'total_orders' => 'Commandes',
            'total_spent' => 'Dépenses',
        ], 'clients', $format);
    }

    private function authorizeVendor($model)
    {
        if ($model->vendor_id !== Auth::user()->vendor_id) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
