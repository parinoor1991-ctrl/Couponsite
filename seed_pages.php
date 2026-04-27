<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check if stores exist
$existing = DB::table('stores')->count();
if ($existing > 0) {
    echo "Data already exists! Skipping...\n";
    exit;
}

// Insert stores one by one
DB::table('stores')->insert([
    'name' => 'Amazon',
    'slug' => 'amazon',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg',
    'description' => 'Find millions of products with exclusive deals and discounts.',
    'website_url' => 'https://amazon.com',
    'affiliate_url' => 'https://amazon.com?tag=mycouponsite-20',
    'coupon_count' => 15,
    'success_rate' => 92,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => 1,
]);

DB::table('stores')->insert([
    'name' => 'Walmart',
    'slug' => 'walmart',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/c/ca/Walmart_logo.svg',
    'description' => 'Save money on everyday essentials.',
    'website_url' => 'https://walmart.com',
    'affiliate_url' => 'https://walmart.com?tag=mycouponsite',
    'coupon_count' => 12,
    'success_rate' => 88,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => 2,
]);

DB::table('stores')->insert([
    'name' => 'Target',
    'slug' => 'target',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/3e/Target_logo.svg',
    'description' => 'Expect more. Pay less.',
    'website_url' => 'https://target.com',
    'affiliate_url' => 'https://target.com?tag=mycouponsite',
    'coupon_count' => 8,
    'success_rate' => 85,
    'is_featured' => 1,
    'sort_order' => 3,
]);

DB::table('stores')->insert([
    'name' => 'Best Buy',
    'slug' => 'best-buy',
    'logo' => 'https://upload.wikimedia.org/wikipedia/commons/0/0e/BBY_logo.svg',
    'description' => 'Expert service. Unbeatable price.',
    'website_url' => 'https://bestbuy.com',
    'affiliate_url' => 'https://bestbuy.com?tag=mycouponsite',
    'coupon_count' => 10,
    'success_rate' => 90,
    'is_trending' => 1,
    'is_featured' => 1,
    'sort_order' => 4,
]);

// Get store IDs
$amazonId = DB::table('stores')->where('slug', 'amazon')->first()->id;
$walmartId = DB::table('stores')->where('slug', 'walmart')->first()->id;
$targetId = DB::table('stores')->where('slug', 'target')->first()->id;
$bestbuyId = DB::table('stores')->where('slug', 'best-buy')->first()->id;

// Insert Coupons
DB::table('coupons')->insert([
    'store_id' => $amazonId,
    'code' => 'SAVE20',
    'title' => '20% Off Your Order',
    'description' => 'Valid on select items',
    'discount_type' => 'percent',
    'discount_value' => 20,
    'success_rate' => 92,
    'usage_count' => 150,
    'expires_at' => now()->addDays(30),
    'is_verified' => 1,
    'is_trending' => 1,
    'badge' => 'hot',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $amazonId,
    'code' => 'FREESHIP',
    'title' => 'Free Shipping',
    'description' => 'Free shipping on orders over $25',
    'discount_type' => 'fixed',
    'discount_value' => 0,
    'success_rate' => 88,
    'usage_count' => 89,
    'expires_at' => now()->addDays(14),
    'is_verified' => 1,
    'badge' => 'verified',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $amazonId,
    'code' => 'PRIME10',
    'title' => '$10 Off Prime Members',
    'description' => 'Exclusive for Prime members',
    'discount_type' => 'fixed',
    'discount_value' => 10,
    'success_rate' => 95,
    'usage_count' => 234,
    'expires_at' => now()->addDays(7),
    'is_verified' => 1,
    'is_trending' => 1,
    'badge' => 'trending',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $walmartId,
    'code' => 'WALMART15',
    'title' => '15% Off Clothing',
    'description' => 'Valid on apparel items',
    'discount_type' => 'percent',
    'discount_value' => 15,
    'success_rate' => 85,
    'usage_count' => 67,
    'expires_at' => now()->addDays(20),
    'is_verified' => 1,
    'badge' => 'hot',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $walmartId,
    'code' => 'HOME25',
    'title' => '25% Off Home Goods',
    'description' => 'On select home items',
    'discount_type' => 'percent',
    'discount_value' => 25,
    'success_rate' => 82,
    'usage_count' => 45,
    'expires_at' => now()->addDays(10),
    'is_verified' => 1,
    'is_trending' => 1,
    'badge' => 'expiring',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $targetId,
    'code' => 'BEAUTY20',
    'title' => '20% Off Beauty',
    'description' => 'On beauty & wellness',
    'discount_type' => 'percent',
    'discount_value' => 20,
    'success_rate' => 90,
    'usage_count' => 112,
    'expires_at' => now()->addDays(15),
    'is_verified' => 1,
    'badge' => 'verified',
    'is_active' => 1,
]);

DB::table('coupons')->insert([
    'store_id' => $bestbuyId,
    'code' => 'TECH50',
    'title' => '$50 Off $500+',
    'description' => 'On purchases over $500',
    'discount_type' => 'fixed',
    'discount_value' => 50,
    'success_rate' => 88,
    'usage_count' => 34,
    'expires_at' => now()->addDays(21),
    'is_verified' => 1,
    'is_trending' => 1,
    'badge' => 'trending',
    'is_active' => 1,
]);

echo "Sample data created successfully!\n";
