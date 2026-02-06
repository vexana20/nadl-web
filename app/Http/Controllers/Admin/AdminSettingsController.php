<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $heroSlides = Setting::get('hero_slides', []);
        $storeSettings = Setting::getGroup('store');
        
        return view('admin.settings.index', compact('heroSlides', 'storeSettings'));
    }

    public function updateHeroSlides(Request $request)
    {
        $validated = $request->validate([
            'slides' => 'required|array',
            'slides.*.title' => 'nullable|string|max:255',
            'slides.*.subtitle' => 'nullable|string|max:255',
            'slides.*.image' => 'nullable',
            'new_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slides = [];
        $existingSlides = Setting::get('hero_slides', []);

        foreach ($validated['slides'] as $index => $slide) {
            $slideData = [
                'title' => $slide['title'] ?? '',
                'subtitle' => $slide['subtitle'] ?? '',
                'image' => $slide['image'] ?? '',
            ];

            // Handle new image upload
            if ($request->hasFile("new_images.{$index}")) {
                // Delete old image if exists
                if (!empty($slideData['image']) && !str_starts_with($slideData['image'], '/images/')) {
                    Storage::disk('public')->delete($slideData['image']);
                }
                $slideData['image'] = $request->file("new_images.{$index}")->store('hero', 'public');
            }

            $slides[] = $slideData;
        }

        Setting::set('hero_slides', $slides, 'json', 'hero');

        return redirect()->back()->with('success', 'Hero slides berhasil diperbarui!');
    }

    public function addHeroSlide(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slides = Setting::get('hero_slides', []);
        
        $imagePath = $request->file('image')->store('hero', 'public');
        
        $slides[] = [
            'title' => $validated['title'] ?? '',
            'subtitle' => $validated['subtitle'] ?? '',
            'image' => $imagePath,
        ];

        Setting::set('hero_slides', $slides, 'json', 'hero');

        return redirect()->back()->with('success', 'Slide baru berhasil ditambahkan!');
    }

    public function deleteHeroSlide(Request $request)
    {
        $index = $request->input('index');
        $slides = Setting::get('hero_slides', []);

        if (isset($slides[$index])) {
            // Delete image file
            if (!empty($slides[$index]['image']) && !str_starts_with($slides[$index]['image'], '/images/')) {
                Storage::disk('public')->delete($slides[$index]['image']);
            }
            
            array_splice($slides, $index, 1);
            Setting::set('hero_slides', $slides, 'json', 'hero');
        }

        return redirect()->back()->with('success', 'Slide berhasil dihapus!');
    }

    public function updateStore(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:255',
            'store_tagline' => 'nullable|string|max:255',
            'store_description' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'text', 'store');
        }

        return redirect()->back()->with('success', 'Pengaturan toko berhasil diperbarui!');
    }
}
