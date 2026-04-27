<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('products')) {
    DB::statement('CREATE TABLE products (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        store_id BIGINT UNSIGNED NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        price DECIMAL(10,2),
        original_price DECIMAL(10,2),
        discount_percentage INT,
        affiliate_url VARCHAR(255),
        is_featured TINYINT(1) DEFAULT 1,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL,
        INDEX idx_store_id (store_id),
        INDEX idx_is_featured (is_featured),
        INDEX idx_is_active (is_active)
    )');
    echo "Products table created!\n";
}

$productCount = DB::table('products')->count();
if ($productCount > 0) {
    echo "Products already exist!\n";
    exit;
}

$stores = DB::table('stores')->get();

foreach ($stores as $store) {
    DB::table('products')->insert([
        'store_id' => $store->id,
        'name' => $store->name.' Gift Card',
        'description' => 'Perfect gift for everyone',
        'image' => 'https://via.placeholder.com/300x200?text=Gift+Card',
        'price' => 25.00,
        'original_price' => null,
        'discount_percentage' => null,
        'affiliate_url' => $store->affiliate_url.'&product=giftcard',
        'is_featured' => 1,
        'is_active' => 1,
    ]);

    DB::table('products')->insert([
        'store_id' => $store->id,
        'name' => $store->name.' Premium Membership',
        'description' => 'Exclusive benefits for members',
        'image' => 'https://via.placeholder.com/300x200?text=Membership',
        'price' => 99.00,
        'original_price' => 149.00,
        'discount_percentage' => 33,
        'affiliate_url' => $store->affiliate_url.'&product=membership',
        'is_featured' => 1,
        'is_active' => 1,
    ]);

    DB::table('products')->insert([
        'store_id' => $store->id,
        'name' => $store->name.' Bundle Deal',
        'description' => 'Save big with bundle',
        'image' => 'https://via.placeholder.com/300x200?text=Bundle',
        'price' => 49.99,
        'original_price' => 79.99,
        'discount_percentage' => 37,
        'affiliate_url' => $store->affiliate_url.'&product=bundle',
        'is_featured' => 1,
        'is_active' => 1,
    ]);
}

echo "Sample products created!\n";
