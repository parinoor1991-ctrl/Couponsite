<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('blog_posts')) {
    DB::statement('CREATE TABLE blog_posts (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        excerpt TEXT,
        content LONGTEXT,
        image VARCHAR(255),
        category_id BIGINT UNSIGNED,
        is_featured TINYINT(1) DEFAULT 0,
        is_trending TINYINT(1) DEFAULT 0,
        views INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        published_at TIMESTAMP NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL,
        INDEX idx_slug (slug),
        INDEX idx_is_featured (is_featured),
        INDEX idx_is_trending (is_trending)
    )');
    echo "Blog posts table created!\n";
}

if (! Schema::hasTable('blog_categories')) {
    DB::statement('CREATE TABLE blog_categories (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        description TEXT,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL
    )');
    echo "Blog categories table created!\n";
}

$count = DB::table('blog_posts')->count();
if ($count > 0) {
    echo "Blog posts already exist\n";
    exit;
}

// Create blog categories
$cat1 = DB::table('blog_categories')->insertGetId(['name' => 'Deals & Coupons', 'slug' => 'deals-coupons', 'description' => 'Latest deals and coupon codes']);
$cat2 = DB::table('blog_categories')->insertGetId(['name' => 'Shopping Guide', 'slug' => 'shopping-guide', 'description' => 'How to save money shopping']);
$cat3 = DB::table('blog_categories')->insertGetId(['name' => 'Tips & Tricks', 'slug' => 'tips-tricks', 'description' => 'Money saving tips and tricks']);
$cat4 = DB::table('blog_categories')->insertGetId(['name' => 'News', 'slug' => 'news', 'description' => 'Latest news and updates']);

// Create blog posts
DB::table('blog_posts')->insert([
    'title' => 'Top 20 Amazon Coupons for 2024',
    'slug' => 'top-amazon-coupons-2024',
    'excerpt' => 'Discover the best Amazon coupons and promo codes to save big on your purchases.',
    'content' => 'Amazon is the go-to shopping destination for millions of customers. Here are the best ways to save...',
    'image' => 'https://images.unsplash.com/photo-1523474243606-1c1e5e5d2d2e?w=800',
    'category_id' => $cat1,
    'is_featured' => 1,
    'is_trending' => 1,
    'views' => 1250,
    'published_at' => now(),
]);

DB::table('blog_posts')->insert([
    'title' => 'How to Get Free Shipping on Every Order',
    'slug' => 'free-shipping-guide',
    'excerpt' => 'Learn the secrets to getting free shipping on all your online orders.',
    'content' => 'Free shipping can save you a lot of money. Here are the best strategies...',
    'image' => 'https://images.unsplash.com/photo-1563013544-018e0c7d1b3d?w=800',
    'category_id' => $cat3,
    'is_featured' => 1,
    'is_trending' => 1,
    'views' => 890,
    'published_at' => now(),
]);

DB::table('blog_posts')->insert([
    'title' => 'Black Friday Shopping Guide 2024',
    'slug' => 'black-friday-guide-2024',
    'excerpt' => 'Everything you need to know to score the best deals on Black Friday.',
    'content' => 'Black Friday is the biggest shopping day of the year. Here is how to prepare...',
    'image' => 'https://images.unsplash.com/photo-1607082350899-7e2aa7119c41?w=800',
    'category_id' => $cat1,
    'is_featured' => 1,
    'views' => 720,
    'published_at' => now(),
]);

DB::table('blog_posts')->insert([
    'title' => 'Best Times to Shop for Each Category',
    'slug' => 'best-times-to-shop',
    'excerpt' => 'Timing your purchases right can save you hundreds of dollars.',
    'content' => 'Knowing when to shop can make a big difference in savings. Here is the best timing guide...',
    'image' => 'https://images.unsplash.com/photo-1556742049-0c8c11dc1c9c?w=800',
    'category_id' => $cat2,
    'is_trending' => 1,
    'views' => 450,
    'published_at' => now(),
]);

DB::table('blog_posts')->insert([
    'title' => 'Cyber Monday Deals to Watch',
    'slug' => 'cyber-monday-deals',
    'excerpt' => 'Do not miss these amazing Cyber Monday offers.',
    'content' => 'Cyber Monday brings incredible tech deals. Here are the top picks...',
    'image' => 'https://images.unsplash.com/photo-1519389950473-62bae08e2e84?w=800',
    'category_id' => $cat1,
    'is_featured' => 1,
    'views' => 380,
    'published_at' => now(),
]);

echo "Blog posts created!\n";
