<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['vendor', 'category'])->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');

        $products = Product::with(['vendor', 'category'])->get()->map(function ($product) {
            return [
                'name' => $product->name,
                'sku' => $product->sku ?? 'N/A',
                'category' => $product->category?->name ?? 'N/A',
                'vendor' => $product->vendor?->name ?? 'N/A',
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->is_active ? 'Actif' : 'Inactif',
            ];
        });

        return $this->exportData($products, [
            'name' => 'Produit',
            'sku' => 'SKU',
            'category' => 'Catégorie',
            'vendor' => 'Vendeur',
            'price' => 'Prix',
            'stock' => 'Stock',
            'status' => 'Statut',
        ], 'produits', $format);
    }
}
