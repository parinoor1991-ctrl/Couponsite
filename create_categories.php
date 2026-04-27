<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('categories')) {
    DB::statement('CREATE TABLE categories (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        icon VARCHAR(255),
        description TEXT,
        coupon_count INT DEFAULT 0,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL
    )');
    echo "Categories table created!\n";
}

$count = DB::table('categories')->count();
if ($count > 0) {
    echo "Categories exist\n";
    exit;
}

DB::table('categories')->insert([
    'name' => 'Fashion',
    'slug' => 'fashion',
    'icon' => 'bi-shop',
    'description' => 'Save on clothing, shoes, accessories and more from top fashion retailers.',
    'coupon_count' => 25,
    'sort_order' => 1,
]);

DB::table('categories')->insert([
    'name' => 'Electronics',
    'slug' => 'electronics',
    'icon' => 'bi-laptop',
    'description' => 'Find the best deals on laptops, smartphones, TVs, and gadgets.',
    'coupon_count' => 20,
    'sort_order' => 2,
]);

DB::table('categories')->insert([
    'name' => 'Home & Garden',
    'slug' => 'home-garden',
    'icon' => 'bi-house',
    'description' => 'Transform your home with discounts on furniture, decor, and garden essentials.',
    'coupon_count' => 15,
    'sort_order' => 3,
]);

DB::table('categories')->insert([
    'name' => 'Beauty',
    'slug' => 'beauty',
    'icon' => 'bi-heart',
    'description' => 'Get beauty products at amazing discounts - skincare, makeup, and more.',
    'coupon_count' => 12,
    'sort_order' => 4,
]);

DB::table('categories')->insert([
    'name' => 'Sports',
    'slug' => 'sports',
    'icon' => 'bi-snowboard',
    'description' => 'Gear up with deals on sports equipment, athletic wear, and fitness.',
    'coupon_count' => 10,
    'sort_order' => 5,
]);

DB::table('categories')->insert([
    'name' => 'Toys & Games',
    'slug' => 'toys-games',
    'icon' => 'bi-joystick',
    'description' => 'Fun savings on toys, games, and entertainment for all ages.',
    'coupon_count' => 8,
    'sort_order' => 6,
]);

echo "Categories created!\n";
