<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\OrderInquiry;
use App\Models\StoreSetting;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function stats()
    {
        $totalProducts = Product::count();
        $inStockCount = Product::where('in_stock', true)->count();
        $outOfStockCount = Product::where('in_stock', false)->count();
        $categoriesCount = Category::where('is_active', true)->count();
        $totalInquiries = OrderInquiry::count();
        $newInquiries = OrderInquiry::where('status', 'New')->count();
        $totalValue = Product::where('in_stock', true)->sum('price');

        $recentInquiries = OrderInquiry::latest()->take(10)->get();

        return response()->json([
            'success' => true,
            'stats' => [
                'total_products' => $totalProducts,
                'in_stock' => $inStockCount,
                'out_of_stock' => $outOfStockCount,
                'categories' => $categoriesCount,
                'total_inquiries' => $totalInquiries,
                'new_inquiries' => $newInquiries,
                'inventory_value' => $totalValue,
                'sync_version' => StoreSetting::getSyncVersion(),
            ],
            'recent_inquiries' => $recentInquiries,
        ]);
    }

    // ── PRODUCTS ──
    public function products()
    {
        $products = Product::orderBy('sort_order')->latest()->get();
        return response()->json(['success' => true, 'products' => $products]);
    }

    public function productStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:50',
            'fabric' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sizes' => 'nullable|string',
            'in_stock' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'image' => 'nullable|image|max:15360', // 15MB
            'image_url' => 'nullable|string',
            'images.*' => 'nullable|image|max:15360',
            'gallery_urls' => 'nullable|string',
        ]);

        $publicDir = is_dir(base_path('public_html')) ? base_path('public_html') : public_path();
        $targetDir = $publicDir . '/assets/uploads';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        // Secondary backup dir if both exist
        $backupDir = base_path('public/assets/uploads');
        if (!is_dir($backupDir)) {
            @mkdir($backupDir, 0777, true);
        }

        $imageUrl = 'assets/product_kurti.jpg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'prod_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            @copy($targetDir . '/' . $filename, $backupDir . '/' . $filename);
            @chmod($targetDir . '/' . $filename, 0644);
            $imageUrl = 'assets/uploads/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        // Additional 2-3 Gallery Images
        $gallery = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $extraFile) {
                if ($extraFile && $extraFile->isValid()) {
                    $extraName = 'prod_gal_' . time() . '_' . Str::random(6) . '.' . $extraFile->getClientOriginalExtension();
                    $extraFile->move($targetDir, $extraName);
                    @copy($targetDir . '/' . $extraName, $backupDir . '/' . $extraName);
                    @chmod($targetDir . '/' . $extraName, 0644);
                    $gallery[] = 'assets/uploads/' . $extraName;
                }
            }
        }
        if (!empty($validated['gallery_urls'])) {
            $extraUrls = array_filter(array_map('trim', explode(',', $validated['gallery_urls'])));
            $gallery = array_merge($gallery, $extraUrls);
        }

        $disc = 0;
        if (!empty($validated['original_price']) && $validated['original_price'] > $validated['price']) {
            $disc = round((($validated['original_price'] - $validated['price']) / $validated['original_price']) * 100);
        }

        $product = Product::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . rand(100, 999),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'discount_percent' => $disc,
            'badge' => $validated['badge'] ?? null,
            'image_url' => $imageUrl,
            'gallery_images' => !empty($gallery) ? $gallery : null,
            'fabric' => $validated['fabric'] ?? 'Pure Cotton',
            'color' => $validated['color'] ?? 'Multicolor',
            'description' => $validated['description'] ?? '',
            'sizes' => $validated['sizes'] ?? 'S, M, L, XL, XXL',
            'in_stock' => $request->boolean('in_stock', true),
            'is_featured' => $request->boolean('is_featured', true),
            'sort_order' => Product::count() + 1,
        ]);

        StoreSetting::updateSyncVersion();

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully! Store synced with 2-3 view photos.',
            'product' => $product,
        ]);
    }

    public function productUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:50',
            'fabric' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sizes' => 'nullable|string',
            'in_stock' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'image' => 'nullable|image|max:15360',
            'image_url' => 'nullable|string',
            'images.*' => 'nullable|image|max:15360',
            'gallery_urls' => 'nullable|string',
        ]);

        $publicDir = is_dir(base_path('public_html')) ? base_path('public_html') : public_path();
        $targetDir = $publicDir . '/assets/uploads';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }
        $backupDir = base_path('public/assets/uploads');
        if (!is_dir($backupDir)) {
            @mkdir($backupDir, 0777, true);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'prod_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            @copy($targetDir . '/' . $filename, $backupDir . '/' . $filename);
            @chmod($targetDir . '/' . $filename, 0644);
            $product->image_url = 'assets/uploads/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $product->image_url = $validated['image_url'];
        }

        // Additional Gallery Images
        $gallery = is_array($product->gallery_images) ? $product->gallery_images : [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $extraFile) {
                if ($extraFile && $extraFile->isValid()) {
                    $extraName = 'prod_gal_' . time() . '_' . Str::random(6) . '.' . $extraFile->getClientOriginalExtension();
                    $extraFile->move($targetDir, $extraName);
                    @copy($targetDir . '/' . $extraName, $backupDir . '/' . $extraName);
                    @chmod($targetDir . '/' . $extraName, 0644);
                    $gallery[] = 'assets/uploads/' . $extraName;
                }
            }
        }
        if (!empty($validated['gallery_urls'])) {
            $extraUrls = array_filter(array_map('trim', explode(',', $validated['gallery_urls'])));
            $gallery = array_merge($gallery, $extraUrls);
        }
        $product->gallery_images = !empty($gallery) ? array_values(array_unique($gallery)) : null;

        $disc = 0;
        if (!empty($validated['original_price']) && $validated['original_price'] > $validated['price']) {
            $disc = round((($validated['original_price'] - $validated['price']) / $validated['original_price']) * 100);
        }

        $product->title = $validated['title'];
        $product->category = $validated['category'];
        $product->price = $validated['price'];
        $product->original_price = $validated['original_price'] ?? null;
        $product->discount_percent = $disc;
        $product->badge = $validated['badge'] ?? null;
        $product->fabric = $validated['fabric'] ?? $product->fabric ?? 'Pure Cotton';
        $product->color = $validated['color'] ?? $product->color ?? 'Multicolor';
        $product->description = $validated['description'] ?? '';
        $product->sizes = $validated['sizes'] ?? 'S, M, L, XL, XXL';
        $product->in_stock = $request->boolean('in_stock');
        $product->is_featured = $request->boolean('is_featured');
        $product->save();

        StoreSetting::updateSyncVersion();

        return response()->json([
            'success' => true,
            'message' => 'Product updated & synced live with multi-image gallery!',
            'product' => $product,
        ]);
    }

    public function productToggleStock($id)
    {
        $product = Product::findOrFail($id);
        $product->in_stock = !$product->in_stock;
        $product->save();

        StoreSetting::updateSyncVersion();

        return response()->json([
            'success' => true,
            'in_stock' => $product->in_stock,
            'message' => $product->in_stock ? 'Marked In-Stock' : 'Marked Out-of-Stock',
        ]);
    }

    public function productDelete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        StoreSetting::updateSyncVersion();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully & synced live.',
        ]);
    }

    // ── CATEGORIES ──
    public function categories()
    {
        $categories = Category::orderBy('sort_order')->get();
        return response()->json(['success' => true, 'categories' => $categories]);
    }

    public function categoryStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'image' => 'nullable|image|max:10240',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $imageUrl = 'assets/collection_banner.jpg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'cat_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads'), $filename);
            $imageUrl = 'assets/uploads/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'image_url' => $imageUrl,
            'description' => $validated['description'] ?? '',
            'is_active' => true,
            'sort_order' => Category::count() + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created & synced live!',
            'category' => $category,
        ]);
    }

    public function categoryDelete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted.',
        ]);
    }

    // ── HERO SLIDER / BANNERS ──
    public function slides()
    {
        $slides = HeroSlide::orderBy('sort_order')->get();
        return response()->json(['success' => true, 'slides' => $slides]);
    }

    public function slideStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'tag' => 'nullable|string|max:100',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:50',
            'button_url' => 'nullable|string|max:200',
            'image' => 'nullable|image|max:15360',
            'image_url' => 'nullable|string',
        ]);

        $imageUrl = 'assets/hero_banner.jpg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads'), $filename);
            $imageUrl = 'assets/uploads/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $slide = HeroSlide::create([
            'title' => $validated['title'],
            'tag' => $validated['tag'] ?? 'NEW SEASON 2026',
            'subtitle' => $validated['subtitle'] ?? '',
            'button_text' => $validated['button_text'] ?? 'Explore Collection',
            'button_url' => $validated['button_url'] ?? '#products',
            'image_url' => $imageUrl,
            'is_active' => true,
            'sort_order' => HeroSlide::count() + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hero Slide added & updated on live website!',
            'slide' => $slide,
        ]);
    }

    public function slideToggle($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->is_active = !$slide->is_active;
        $slide->save();

        return response()->json([
            'success' => true,
            'is_active' => $slide->is_active,
            'message' => $slide->is_active ? 'Slide activated' : 'Slide deactivated',
        ]);
    }

    public function slideDelete($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slide removed & synced.',
        ]);
    }

    // ── INQUIRIES & ORDERS ──
    public function inquiries()
    {
        $inquiries = OrderInquiry::latest()->get();
        return response()->json(['success' => true, 'inquiries' => $inquiries]);
    }

    public function inquiryUpdateStatus(Request $request, $id)
    {
        $inquiry = OrderInquiry::findOrFail($id);
        $inquiry->status = $request->input('status', 'Contacted');
        $inquiry->notes = $request->input('notes', $inquiry->notes);
        $inquiry->save();

        return response()->json([
            'success' => true,
            'message' => 'Inquiry status updated to ' . $inquiry->status,
            'inquiry' => $inquiry,
        ]);
    }

    public function inquiryDelete($id)
    {
        $inquiry = OrderInquiry::findOrFail($id);
        $inquiry->delete();

        return response()->json([
            'success' => true,
            'message' => 'Inquiry record removed.',
        ]);
    }

    // ── STORE SETTINGS ──
    public function settings()
    {
        $settings = [
            'store_name' => StoreSetting::getVal('store_name', 'Western Collection'),
            'tagline' => StoreSetting::getVal('tagline', 'Premium Ladies Garments • Fancy Bazar'),
            'phone' => StoreSetting::getVal('phone', '+91 97063 56214'),
            'whatsapp' => StoreSetting::getVal('whatsapp', '919706356214'),
            'address' => StoreSetting::getVal('address', 'Fashion Platinum Market, S.S. Road, Fancy Bazar, Guwahati'),
            'announcement' => StoreSetting::getVal('announcement', '✨ FESTIVE ELEGANCE SALE • FLAT 25% OFF ON EXCLUSIVE DESIGNER KURTIS & PLAZOS ✨'),
            'currency_symbol' => StoreSetting::getVal('currency_symbol', '₹'),
            'sync_version' => StoreSetting::getSyncVersion(),
        ];

        return response()->json(['success' => true, 'settings' => $settings]);
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'nullable|string|max:150',
            'tagline' => 'nullable|string|max:250',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:400',
            'announcement' => 'nullable|string|max:500',
        ]);

        foreach ($data as $k => $v) {
            if ($v !== null) {
                StoreSetting::setVal($k, $v);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Store settings & Announcement bar updated live on website!',
            'sync_version' => StoreSetting::getSyncVersion(),
        ]);
    }
}
