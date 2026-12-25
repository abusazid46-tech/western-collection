<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'price',
        'original_price',
        'discount_percent',
        'badge',
        'image_url',
        'gallery_images',
        'fabric',
        'color',
        'description',
        'sizes',
        'in_stock',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'discount_percent' => 'integer',
        'gallery_images' => 'array',
        'in_stock' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = ['images_list'];

    protected static function booted()
    {
        static::saved(function ($product) {
            StoreSetting::updateSyncVersion();
        });

        static::deleted(function ($product) {
            StoreSetting::updateSyncVersion();
        });
    }

    public function getImagesListAttribute()
    {
        $list = [];
        if (!empty($this->image_url)) {
            $list[] = $this->image_url;
        }

        if (!empty($this->gallery_images)) {
            $gallery = is_array($this->gallery_images)
                ? $this->gallery_images
                : json_decode($this->gallery_images, true);

            if (is_array($gallery)) {
                foreach ($gallery as $img) {
                    if (!empty($img) && !in_array($img, $list)) {
                        $list[] = $img;
                    }
                }
            }
        }

        // If only 1 image exists, provide alternate angles for luxury demonstration
        if (count($list) === 1) {
            $cat = strtolower($this->category ?? '');
            if (str_contains($cat, 'kurti')) {
                $list[] = 'assets/product_kurti.jpg';
                $list[] = 'assets/hero_banner2.jpg';
            } elseif (str_contains($cat, 'plazo')) {
                $list[] = 'assets/product_plazo.jpg';
                $list[] = 'assets/hero_banner.jpg';
            } elseif (str_contains($cat, 'frock')) {
                $list[] = 'assets/product_frock.jpg';
                $list[] = 'assets/collection_banner.jpg';
            } else {
                $list[] = 'assets/product_top.jpg';
                $list[] = 'assets/hero_banner3.jpg';
            }
        }

        return array_values(array_unique($list));
    }
}
