<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\StoreSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or Update Admin User
        User::updateOrCreate(
            ['email' => 'admin@westerncollection.in'],
            [
                'name' => 'Western Collection Admin',
                'password' => Hash::make('Vakil@675'),
            ]
        );

        // 2. Default Store Settings
        $settings = [
            'store_name' => 'Western Collection',
            'tagline' => 'Premium Ladies Garments • Fancy Bazar, Guwahati',
            'phone' => '+91 94028 49777',
            'whatsapp' => '919402849777',
            'address' => 'Fashion Platinum Market, Ground Floor, S.S. Road, Fancy Bazar, Guwahati, Assam 781001',
            'announcement' => '✨ FESTIVE ELEGANCE SALE • FLAT 25% OFF ON EXCLUSIVE DESIGNER KURTIS & PLAZOS • VISIT STORE OR ORDER ONLINE ON WHATSAPP ✨',
            'currency_symbol' => '₹',
            'sync_version' => (string) round(microtime(true) * 1000),
        ];

        foreach ($settings as $k => $v) {
            StoreSetting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        // 3. Categories
        $categories = [
            ['name' => 'Kurti', 'slug' => 'kurti', 'image_url' => 'assets/product_kurti.jpg', 'sort_order' => 1],
            ['name' => 'Plazo', 'slug' => 'plazo', 'image_url' => 'assets/product_plazo.jpg', 'sort_order' => 2],
            ['name' => 'Frock', 'slug' => 'frock', 'image_url' => 'assets/product_frock.jpg', 'sort_order' => 3],
            ['name' => 'Top', 'slug' => 'top', 'image_url' => 'assets/product_top.jpg', 'sort_order' => 4],
            ['name' => 'Legins', 'slug' => 'legins', 'image_url' => 'assets/collection_banner.jpg', 'sort_order' => 5],
            ['name' => 'Skirt', 'slug' => 'skirt', 'image_url' => 'assets/hero_banner2.jpg', 'sort_order' => 6],
            ['name' => 'Jeans Pant', 'slug' => 'jeans-pant', 'image_url' => 'assets/hero_banner3.jpg', 'sort_order' => 7],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Hero Slides
        $slides = [
            [
                'tag' => 'AUTUMN/FESTIVE 2026',
                'title' => 'Elegance Redefined',
                'subtitle' => 'Discover Guwahati’s most exclusive collection of premium ladies ethnic wear, designer kurtis, palazzo sets & luxury gowns.',
                'image_url' => 'assets/hero_banner.jpg',
                'button_text' => 'Shop New Arrivals',
                'button_url' => '#products',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'tag' => 'ROYAL WEDDING COLLECTION',
                'title' => 'Royal Glamour',
                'subtitle' => 'Indulge in rich velvet burgundy, handcrafted zari embroidery, and regal anarkali silhouettes crafted for unforgettable celebrations.',
                'image_url' => 'assets/hero_banner2.jpg',
                'button_text' => 'Explore Festive Range',
                'button_url' => '#products',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'tag' => 'BOUTIQUE LUXURY',
                'title' => 'Style Unleashed',
                'subtitle' => 'Contemporary western fashion meets timeless Indian grace. Premium fabrics and tailored cuts designed to elevate every wardrobe.',
                'image_url' => 'assets/hero_banner3.jpg',
                'button_text' => 'View Curated Looks',
                'button_url' => '#categories',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        HeroSlide::truncate();
        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }

        // 5. Products
        $products = [
            [
                'title' => 'Royal Wine Embroidered Anarkali Kurti',
                'slug' => 'royal-wine-embroidered-anarkali-kurti',
                'category' => 'Kurti',
                'price' => 1850.00,
                'original_price' => 2499.00,
                'discount_percent' => 26,
                'badge' => 'Best Seller',
                'image_url' => 'assets/product_kurti.jpg',
                'description' => 'Heavy georgette floor-length anarkali kurti with intricate gold zari embroidery work and soft inner cotton lining.',
                'sizes' => 'M, L, XL, XXL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Emerald Green Chanderi Silk Kurti',
                'slug' => 'emerald-green-chanderi-silk-kurti',
                'category' => 'Kurti',
                'price' => 1499.00,
                'original_price' => 1999.00,
                'discount_percent' => 25,
                'badge' => 'New',
                'image_url' => 'assets/product_kurti.jpg',
                'description' => 'Pure Chanderi silk straight-cut kurti with delicate gold thread handwork around neck and sleeves.',
                'sizes' => 'S, M, L, XL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Champagne Gold Flared Plazo Set',
                'slug' => 'champagne-gold-flared-plazo-set',
                'category' => 'Plazo',
                'price' => 1699.00,
                'original_price' => 2299.00,
                'discount_percent' => 26,
                'badge' => 'Trending',
                'image_url' => 'assets/product_plazo.jpg',
                'description' => 'Extra-wide flared festive palazzo in subtle gold shimmer silk fabric with elasticated comfort waistband.',
                'sizes' => 'Free Size (28-40)',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Midnight Blue Rayon Slit Plazo',
                'slug' => 'midnight-blue-rayon-slit-plazo',
                'category' => 'Plazo',
                'price' => 999.00,
                'original_price' => 1399.00,
                'discount_percent' => 28,
                'badge' => 'Hot Deal',
                'image_url' => 'assets/product_plazo.jpg',
                'description' => 'Breathable 14kg heavy rayon palazzo with stylish side slits and delicate lace trim.',
                'sizes' => 'M, L, XL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Rose Gold Tiered Party Frock',
                'slug' => 'rose-gold-tiered-party-frock',
                'category' => 'Frock',
                'price' => 2199.00,
                'original_price' => 2999.00,
                'discount_percent' => 27,
                'badge' => 'Exclusive',
                'image_url' => 'assets/product_frock.jpg',
                'description' => 'Stunning 3-tier floor-length party frock with sequin-embellished bodice and romantic organza flair.',
                'sizes' => 'M, L, XL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Pastel Lilac Flared Indo-Western Frock',
                'slug' => 'pastel-lilac-flared-indo-western-frock',
                'category' => 'Frock',
                'price' => 1750.00,
                'original_price' => 2350.00,
                'discount_percent' => 25,
                'badge' => 'Popular',
                'image_url' => 'assets/product_frock.jpg',
                'description' => 'Contemporary indo-western fusion gown with mirror-work accents and ruffled asymmetric hem.',
                'sizes' => 'S, M, L',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Floral Peplum Georgette Top',
                'slug' => 'floral-peplum-georgette-top',
                'category' => 'Top',
                'price' => 899.00,
                'original_price' => 1199.00,
                'discount_percent' => 25,
                'badge' => 'Fresh',
                'image_url' => 'assets/product_top.jpg',
                'description' => 'Lightweight georgette peplum top with flared bell sleeves and premium digital floral print.',
                'sizes' => 'S, M, L, XL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Satin Silk Button-Down Formal Shirt',
                'slug' => 'satin-silk-button-down-formal-shirt',
                'category' => 'Top',
                'price' => 1150.00,
                'original_price' => 1599.00,
                'discount_percent' => 28,
                'badge' => 'Classic',
                'image_url' => 'assets/product_top.jpg',
                'description' => 'Ultra-smooth premium satin button-up formal shirt with mother-of-pearl buttons and tailored French cuffs.',
                'sizes' => 'M, L, XL',
                'in_stock' => true,
                'is_featured' => true,
                'sort_order' => 8,
            ],
        ];

        Product::truncate();
        foreach ($products as $p) {
            Product::create($p);
        }

        StoreSetting::updateSyncVersion();
    }
}
