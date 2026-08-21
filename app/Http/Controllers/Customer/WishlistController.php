<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $productIds = session()->get('wishlist', []);
        $products = Product::whereIn('id', $productIds)
            ->with(['vendor', 'category'])
            ->get();

        return view('customer.wishlist.index', compact('products'));
    }
}
