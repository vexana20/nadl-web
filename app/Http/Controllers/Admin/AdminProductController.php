<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('slug', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = Product::count();

        return view('admin.products.index', compact('products', 'q', 'total'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:products,slug',
            'category_id'      => 'nullable|exists:categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'description'      => 'nullable|string',
            'price'            => 'required|integer|min:0',
            'compare_at_price' => 'nullable|integer|min:0',
            'stock'            => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'        => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'available_sizes'  => 'nullable|string',
            'available_colors' => 'nullable|string',
        ]);

        // Auto-generate slug
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['stock'] = $validated['stock'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        // Parse sizes and colors from comma-separated string
        $validated['available_sizes'] = !empty($validated['available_sizes']) 
            ? array_map('trim', explode(',', $validated['available_sizes'])) 
            : null;
        $validated['available_colors'] = !empty($validated['available_colors']) 
            ? array_map('trim', explode(',', $validated['available_colors'])) 
            : null;

        // Handle main image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Remove gallery from validated before creating product
        unset($validated['gallery']);
        
        $product = Product::create($validated);

        // Handle gallery uploads (multiple images/videos)
        if ($request->hasFile('gallery')) {
            $sortOrder = 0;
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products/gallery', 'public');
                $type = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'type' => $type,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        // Create notification
        AdminNotification::notify(
            'system',
            'Produk Baru Ditambahkan',
            "Produk \"{$product->name}\" telah ditambahkan ke katalog.",
            ['product_id' => $product->id]
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:products,slug,' . $product->id,
            'category_id'      => 'nullable|exists:categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'description'      => 'nullable|string',
            'price'            => 'required|integer|min:0',
            'compare_at_price' => 'nullable|integer|min:0',
            'stock'            => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'        => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:10240',
            'available_sizes'  => 'nullable|string',
            'available_colors' => 'nullable|string',
            'delete_images'    => 'nullable|array',
        ]);

        $validated['stock'] = $validated['stock'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        // Parse sizes and colors
        $validated['available_sizes'] = !empty($validated['available_sizes']) 
            ? array_map('trim', explode(',', $validated['available_sizes'])) 
            : null;
        $validated['available_colors'] = !empty($validated['available_colors']) 
            ? array_map('trim', explode(',', $validated['available_colors'])) 
            : null;

        // Handle main image upload
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Delete selected gallery images
        if (!empty($validated['delete_images'])) {
            foreach ($validated['delete_images'] as $imageId) {
                $img = ProductImage::find($imageId);
                if ($img && $img->product_id === $product->id) {
                    Storage::disk('public')->delete($img->path);
                    $img->delete();
                }
            }
        }

        // Remove gallery and delete_images from validated
        unset($validated['gallery'], $validated['delete_images']);

        $product->update($validated);

        // Handle new gallery uploads
        if ($request->hasFile('gallery')) {
            $sortOrder = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products/gallery', 'public');
                $type = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'type' => $type,
                    'sort_order' => ++$sortOrder,
                ]);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        // Check if product has order items
        $orderItemsCount = \DB::table('order_items')->where('product_id', $product->id)->count();
        
        if ($orderItemsCount > 0) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Produk tidak bisa dihapus karena sudah ada di ' . $orderItemsCount . ' pesanan. Nonaktifkan produk saja jika tidak ingin ditampilkan.');
        }

        // Delete main image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete gallery images
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        $product->images()->delete();

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
