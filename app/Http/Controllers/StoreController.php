<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home(Request $request)
    {
        $q = $request->query('q');
        $categorySlug = $request->query('category');

        // Get all active categories for the filter
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('name')
            ->get();

        // Get current category if filtering
        $currentCategory = null;
        if ($categorySlug) {
            $currentCategory = Category::where('slug', $categorySlug)
                ->where('is_active', true)
                ->first();
        }

        $products = Product::query()
            ->where('is_active', true)
            ->when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->when($currentCategory, fn ($query) => $query->where('category_id', $currentCategory->id))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('store.home', compact('products', 'categories', 'currentCategory'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('store.show', compact('product'));
    }
}
