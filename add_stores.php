<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check existing stores count
$existing = DB::table('stores')->count();
$startOrder = $existing + 1;

// Add more popular stores
DB::table('stores')->insert([
    'name' => 'Nike',
    'slug' => 'nike',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/aa/Logo_NIKE.svg',
    'description' => 'Athletic footwear, apparel, and equipment.',
    'website_url' => 'https://nike.com',
    'affiliate_url' => 'https://nike.com?tag=mycouponsite',
    'coupon_count' => 12,
    'success_rate' => 85,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder,
]);

DB::table('stores')->insert([
    'name' => 'Macy\'s',
    'slug' => 'macys',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d5/Macy%27s_logo.svg',
    'description' => 'Department store with fashion and home goods.',
    'website_url' => 'https://macys.com',
    'affiliate_url' => 'https://macys.com?tag=mycouponsite',
    'coupon_count' => 18,
    'success_rate' => 82,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 1,
]);

DB::table('stores')->insert([
    'name' => 'Sephora',
    'slug' => 'sephora',
    'logo' => 'https://upload.wikimedia.org/wikipedia/en/5/5d/Septa_Sephora_Logo.svg',
    'description' => 'Beauty and cosmetics retailer.',
    'website_url' => 'https://sephora.com',
    'affiliate_url' => 'https://sephora.com?tag=mycouponsite',
    'coupon_count' => 15,
    'success_rate' => 90,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 2,
]);

DB::table('stores')->insert([
    'name' => 'Home Depot',
    'slug' => 'home-depot',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5f/The_Home_Depot.svg',
    'description' => 'Home improvement and construction supplies.',
    'website_url' => 'https://homedepot.com',
    'affiliate_url' => 'https://homedepot.com?tag=mycouponsite',
    'coupon_count' => 10,
    'success_rate' => 78,
    'is_featured' => 1,
    'sort_order' => $startOrder + 3,
]);

DB::table('stores')->insert([
    'name' => 'Lowe\'s',
    'slug' => 'lowes',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Lowe%27s_Logo.svg',
    'description' => 'Home improvement retailer.',
    'website_url' => 'https://lowes.com',
    'affiliate_url' => 'https://lowes.com?tag=mycouponsite',
    'coupon_count' => 8,
    'success_rate' => 75,
    'is_featured' => 1,
    'sort_order' => $startOrder + 4,
]);

DB::table('stores')->insert([
    'name' => 'Costco',
    'slug' => 'costco',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Costco_Logo.svg',
    'description' => 'Wholesale warehouse stores.',
    'website_url' => 'https://costco.com',
    'affiliate_url' => 'https://costco.com?tag=mycouponsite',
    'coupon_count' => 6,
    'success_rate' => 88,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 5,
]);

DB::table('stores')->insert([
    'name' => 'CVS Health',
    'slug' => 'cvs',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/CVS_Health_logo.svg',
    'description' => 'Pharmacy and health care.',
    'website_url' => 'https://cvs.com',
    'affiliate_url' => 'https://cvs.com?tag=mycouponsite',
    'coupon_count' => 14,
    'success_rate' => 80,
    'is_featured' => 1,
    'sort_order' => $startOrder + 6,
]);

DB::table('stores')->insert([
    'name' => 'Walgreens',
    'slug' => 'walgreens',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/8/83/Walgreens_logo.svg',
    'description' => 'Pharmacy and convenience store.',
    'website_url' => 'https://walgreens.com',
    'affiliate_url' => 'https://walgreens.com?tag=mycouponsite',
    'coupon_count' => 12,
    'success_rate' => 78,
    'is_featured' => 1,
    'sort_order' => $startOrder + 7,
]);

DB::table('stores')->insert([
    'name' => 'Wayfair',
    'slug' => 'wayfair',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/2c/Wayfair_Logo.svg',
    'description' => 'Online home goods store.',
    'website_url' => 'https://wayfair.com',
    'affiliate_url' => 'https://wayfair.com?tag=mycouponsite',
    'coupon_count' => 16,
    'success_rate' => 85,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 8,
]);

DB::table('stores')->insert([
    'name' => 'Nordstrom',
    'slug' => 'nordstrom',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d6/Nordstrom_logo.svg',
    'description' => 'Luxury department store.',
    'website_url' => 'https://nordstrom.com',
    'affiliate_url' => 'https://nordstrom.com?tag=mycouponsite',
    'coupon_count' => 10,
    'success_rate' => 82,
    'is_featured' => 1,
    'sort_order' => $startOrder + 9,
]);

DB::table('stores')->insert([
    'name' => 'Adidas',
    'slug' => 'adidas',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d6/Adidas_Logo.svg',
    'description' => 'Sportswear and athletic gear.',
    'website_url' => 'https://adidas.com',
    'affiliate_url' => 'https://adidas.com?tag=mycouponsite',
    'coupon_count' => 11,
    'success_rate' => 83,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 10,
]);

DB::table('stores')->insert([
    'name' => 'GameStop',
    'slug' => 'gamestop',
    'logo' => 'https://upload.wikimedia.org/wikipedia/en/c/c2/GameStop_Logo.svg',
    'description' => 'Video game retailer.',
    'website_url' => 'https://gamestop.com',
    'affiliate_url' => 'https://gamestop.com?tag=mycouponsite',
    'coupon_count' => 9,
    'success_rate' => 76,
    'is_featured' => 1,
    'sort_order' => $startOrder + 11,
]);

DB::table('stores')->insert([
    'name' => 'Old Navy',
    'slug' => 'old-navy',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5b/Old_Navy_Logo.svg',
    'description' => 'Casual family clothing.',
    'website_url' => 'https://oldnavy.com',
    'affiliate_url' => 'https://oldnavy.com?tag=mycouponsite',
    'coupon_count' => 8,
    'success_rate' => 80,
    'is_featured' => 1,
    'sort_order' => $startOrder + 12,
]);

DB::table('stores')->insert([
    'name' => 'Gap',
    'slug' => 'gap',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/6e/Gap_Logo.svg',
    'description' => 'American clothing retailer.',
    'website_url' => 'https://gap.com',
    'affiliate_url' => 'https://gap.com?tag=mycouponsite',
    'coupon_count' => 7,
    'success_rate' => 77,
    'is_featured' => 1,
    'sort_order' => $startOrder + 13,
]);

DB::table('stores')->insert([
    'name' => 'H&M',
    'slug' => 'hm',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/31/H%26M_Logo.svg',
    'description' => 'Swedish clothing retailer.',
    'website_url' => 'https://hm.com',
    'affiliate_url' => 'https://hm.com?tag=mycouponsite',
    'coupon_count' => 9,
    'success_rate' => 75,
    'is_featured' => 1,
    'sort_order' => $startOrder + 14,
]);

DB::table('stores')->insert([
    'name' => 'Zara',
    'slug' => 'zara',
    'logo' => 'https://upload.wikimedia.org.org/wikipedia/commons/6/64/Zara_Logo.svg',
    'description' => 'Spanish clothing retailer.',
    'website_url' => 'https://zara.com',
    'affiliate_url' => 'https://zara.com?tag=mycouponsite',
    'coupon_count' => 6,
    'success_rate' => 72,
    'is_featured' => 1,
    'sort_order' => $startOrder + 15,
]);

DB::table('stores')->insert([
    'name' => 'Uber',
    'slug' => 'uber',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Uber_logo.svg',
    'description' => 'Ride sharing and delivery.',
    'website_url' => 'https://uber.com',
    'affiliate_url' => 'https://uber.com?tag=mycouponsite',
    'coupon_count' => 8,
    'success_rate' => 85,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 16,
]);

DB::table('stores')->insert([
    'name' => 'Lyft',
    'slug' => 'lyft',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/c/c2/Lyft_Logo.svg',
    'description' => 'Ride sharing app.',
    'website_url' => 'https://lyft.com',
    'affiliate_url' => 'https://lyft.com?tag=mycouponsite',
    'coupon_count' => 6,
    'success_rate' => 80,
    'is_featured' => 1,
    'sort_order' => $startOrder + 17,
]);

DB::table('stores')->insert([
    'name' => 'Grubhub',
    'slug' => 'grubhub',
    'logo' => 'https://upload.wikimedia.org/wikipedia/en/4/41/Grubhub_Logo.svg',
    'description' => 'Food delivery service.',
    'website_url' => 'https://grubhub.com',
    'affiliate_url' => 'https://grubhub.com?tag=mycouponsite',
    'coupon_count' => 7,
    'success_rate' => 78,
    'is_featured' => 1,
    'sort_order' => $startOrder + 18,
]);

DB::table('stores')->insert([
    'name' => 'Doordash',
    'slug' => 'doordash',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/b/b9/DoorDash_Logo.svg',
    'description' => 'Food delivery platform.',
    'website_url' => 'https://doordash.com',
    'affiliate_url' => 'https://doordash.com?tag=mycouponsite',
    'coupon_count' => 9,
    'success_rate' => 82,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => $startOrder + 19,
]);

echo "Added 20 more stores!\n";
