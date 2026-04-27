<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('banners')) {
    DB::statement('CREATE TABLE banners (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        subtitle VARCHAR(255),
        image VARCHAR(255),
        link VARCHAR(255),
        link_text VARCHAR(255),
        type ENUM("deal", "product", "blog", "store") DEFAULT "deal",
        is_active TINYINT(1) DEFAULT 1,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL
    )');
    echo "Banners table created!\n";
}

$count = DB::table('banners')->count();
if ($count > 0) {
    echo "Banners exist\n";
    exit;
}

// Add sample banners
DB::table('banners')->insert([
    'title' => 'Summer Sale',
    'subtitle' => 'Up to 50% off on all items',
    'image' => 'https://images.unsplash.com/photo-1607082349566-187342175e53?w=1200',
    'link' => '/search?q=summer',
    'link_text' => 'Shop Now',
    'type' => 'deal',
    'is_active' => 1,
    'sort_order' => 1,
]);

DB::table('banners')->insert([
    'title' => 'Electronics Deals',
    'subtitle' => 'Laptops, Phones & More',
    'image' => 'https://images.unsplash.com/photo-1593640403522-8c575d8e42d4?w=1200',
    'link' => '/category/electronics',
    'link_text' => 'Browse Electronics',
    'type' => 'deal',
    'is_active' => 1,
    'sort_order' => 2,
]);

DB::table('banners')->insert([
    'title' => 'Fashion Week',
    'subtitle' => 'Trending Styles 2024',
    'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=1200',
    'link' => '/category/fashion',
    'link_text' => 'Explore Fashion',
    'type' => 'deal',
    'is_active' => 1,
    'sort_order' => 3,
]);

echo "Sample banners created!\n";
