<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with(['users'])->paginate(15);
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        Vendor::create($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendeur créé avec succès.');
    }

    public function show(Vendor $vendor)
    {
        return view('admin.vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $vendor->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ]);

        $vendor->update($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendeur mis à jour avec succès.');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->softDelete();
        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendeur retiré de la plateforme avec succès.');
    }

    public function approve(Vendor $vendor)
    {
        $vendor->approve();

        return redirect()->back()->with('success', 'Vendeur approuvé avec succès.');
    }

    public function suspend(Vendor $vendor)
    {
        $vendor->suspend('Suspendu par l\'administrateur');
        return redirect()->back()->with('success', 'Vendeur suspendu.');
    }

    public function activate(Vendor $vendor)
    {
        $vendor->activate();
        return redirect()->back()->with('success', 'Vendeur activé.');
    }

    public function pending(Vendor $vendor)
    {
        $vendor->update([
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'is_active' => false,
            'is_verified' => false,
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Le vendeur a été mis en attente.');
    }

    public function withdraw(Vendor $vendor)
    {
        $vendor->withdraw('Retrait administratif');
        return redirect()->back()->with('success', 'La boutique a été retirée de la plateforme.');
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');

        $vendors = Vendor::with(['users'])->get()->map(function ($vendor) {
            return [
                'name' => $vendor->name,
                'email' => $vendor->email,
                'phone' => $vendor->phone ?? 'N/A',
                'city' => $vendor->city ?? 'N/A',
                'status' => $vendor->status ?? ($vendor->is_active && $vendor->is_verified ? 'active' : 'inactive'),
                'approved' => $vendor->is_verified ? 'Oui' : 'Non',
            ];
        });

        return $this->exportData($vendors, [
            'name' => 'Vendeur',
            'email' => 'Email',
            'phone' => 'Téléphone',
            'city' => 'Ville',
            'status' => 'Statut',
            'approved' => 'Approuvé',
        ], 'vendeurs', $format);
    }
}
