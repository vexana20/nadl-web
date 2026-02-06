<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminInventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        // Filter by stock status
        if ($request->stock_status === 'low') {
            $query->where('stock', '<=', 5)->where('stock', '>', 0);
        } elseif ($request->stock_status === 'out') {
            $query->where('stock', 0);
        } elseif ($request->stock_status === 'available') {
            $query->where('stock', '>', 5);
        }

        // Search
        if ($request->q) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $products = $query->orderBy('stock', 'asc')->paginate(20);
        
        $stats = [
            'total' => Product::count(),
            'low_stock' => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        return view('admin.inventory.index', compact('products', 'stats'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $oldStock = $product->stock;
        $product->update($validated);

        // Create notification if stock was updated
        if ($oldStock != $validated['stock']) {
            \App\Models\AdminNotification::notify(
                'stock',
                'Stok Diperbarui',
                "Stok {$product->name} diubah dari {$oldStock} menjadi {$validated['stock']}",
                ['product_id' => $product->id]
            );
        }

        return redirect()->back()->with('success', 'Stok produk berhasil diperbarui!');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'stocks' => 'required|array',
            'stocks.*' => 'required|integer|min:0',
        ]);

        foreach ($validated['stocks'] as $productId => $stock) {
            Product::where('id', $productId)->update(['stock' => $stock]);
        }

        return redirect()->back()->with('success', 'Stok produk berhasil diperbarui secara bulk!');
    }
}
