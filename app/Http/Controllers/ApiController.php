<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\StoreSetting;
use App\Models\OrderInquiry;

class ApiController extends Controller
{
    /**
     * Unified Store Data endpoint for ultra-fast frontend hydration.
     */
    public function getStoreData()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $products = Product::orderBy('sort_order')->get();
        $slides = HeroSlide::where('is_active', true)->orderBy('sort_order')->get();

        $settings = [
            'store_name' => StoreSetting::getVal('store_name', 'Western Collection'),
            'tagline' => StoreSetting::getVal('tagline', 'Premium Ladies Garments • Fancy Bazar'),
            'phone' => StoreSetting::getVal('phone', '+91 94028 49777'),
            'whatsapp' => StoreSetting::getVal('whatsapp', '919402849777'),
            'address' => StoreSetting::getVal('address', 'Fashion Platinum Market, S.S. Road, Fancy Bazar, Guwahati'),
            'announcement' => StoreSetting::getVal('announcement', '✨ FESTIVE ELEGANCE SALE • FLAT 25% OFF ON EXCLUSIVE DESIGNER KURTIS & PLAZOS ✨'),
            'currency_symbol' => StoreSetting::getVal('currency_symbol', '₹'),
            'sync_version' => StoreSetting::getSyncVersion(),
        ];

        return response()->json([
            'success' => true,
            'sync_version' => $settings['sync_version'],
            'settings' => $settings,
            'categories' => $categories,
            'products' => $products,
            'slides' => $slides,
            'timestamp' => now()->toIso8601String(),
        ], 200, [
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Ultra-lightweight endpoint polled every 3-5s by frontend to detect updates instantly.
     */
    public function syncCheck()
    {
        return response()->json([
            'success' => true,
            'version' => StoreSetting::getSyncVersion(),
            'timestamp' => now()->toIso8601String(),
        ], 200, [
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Fetch products with optional filtering.
     */
    public function getProducts(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('badge', 'like', "%{$s}%");
            });
        }

        if ($request->boolean('in_stock_only')) {
            $query->where('in_stock', true);
        }

        $products = $query->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'products' => $products,
            'count' => $products->count(),
        ]);
    }

    /**
     * Submit an order / WhatsApp inquiry from frontend.
     */
    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:150',
            'customer_phone' => 'nullable|string|max:50',
            'customer_address' => 'nullable|string|max:300',
            'items_summary' => 'required',
            'total_amount' => 'nullable|numeric',
            'source' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $orderNo = 'WC-' . strtoupper(dechex(time())) . rand(10, 99);

        $itemsSummary = is_array($validated['items_summary'])
            ? json_encode($validated['items_summary'])
            : (string) $validated['items_summary'];

        $inquiry = OrderInquiry::create([
            'order_no' => $orderNo,
            'customer_name' => $validated['customer_name'] ?? 'Walk-in / WhatsApp Guest',
            'customer_phone' => $validated['customer_phone'] ?? 'Via WhatsApp',
            'customer_address' => $validated['customer_address'] ?? null,
            'items_summary' => $itemsSummary,
            'total_amount' => $validated['total_amount'] ?? 0,
            'source' => $validated['source'] ?? 'whatsapp',
            'status' => 'New',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Inquiry registered successfully',
            'order_no' => $orderNo,
            'inquiry_id' => $inquiry->id,
        ]);
    }
}
