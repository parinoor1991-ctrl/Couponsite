<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Get categories
$cat1 = DB::table('blog_categories')->where('slug', 'deals-coupons')->first()->id;
$cat2 = DB::table('blog_categories')->where('slug', 'shopping-guide')->first()->id;
$cat3 = DB::table('blog_categories')->where('slug', 'tips-tricks')->first()->id;
$cat4 = DB::table('blog_categories')->where('slug', 'news')->first()->id;

// Add more blog posts with real images
$blogs = [
    [
        'title' => '20 Best Nike Promo Codes That Actually Work',
        'slug' => 'nike-promo-codes',
        'excerpt' => 'Save on Nike shoes, apparel, and accessories with these verified promo codes.',
        'content' => '<p>Nike offers amazing products for athletes and fitness enthusiasts. Here are the best ways to save on your Nike purchases...</p><h3>Top Nike Deals</h3><p>1. SAVE20 - 20% off your order<br>2. FREESHIP - Free shipping on orders over $50<br>3. MEMBER10 - Extra 10% off for Nike members</p>',
        'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800',
        'category_id' => $cat1,
        'is_featured' => 1,
        'is_trending' => 1,
        'views' => 2100,
    ],
    [
        'title' => 'Walmart vs Target: Where to Find the Best Deals',
        'slug' => 'walmart-vs-target',
        'excerpt' => 'Complete comparison of Walmart and Target to help you find the best prices.',
        'content' => '<p>Both Walmart and Target offer great deals, but knowing where to shop can save you money. Here is our comprehensive comparison...</p><h3>Groceries</h3><p>Walmart generally has lower prices on groceries, while Target offers more premium brands.</p>',
        'image' => 'https://images.unsplash.com/photo-1607082349566-187342175e53?w=800',
        'category_id' => $cat2,
        'is_featured' => 1,
        'is_trending' => 1,
        'views' => 1850,
    ],
    [
        'title' => 'How to Stack Coupon Codes for Maximum Savings',
        'slug' => 'stack-coupon-codes',
        'excerpt' => 'Learn the secret to using multiple coupons at once for huge savings.',
        'content' => '<p>Stacking coupon codes is one of the best ways to maximize your savings. Here is how to do it properly...</p><h3>Tips for Stacking</h3><ul><li>Use a store credit card for extra savings</li><li>Combine with printable coupons</li><li>Shop during sales events</li></ul>',
        'image' => 'https://images.unsplash.com/photo-1556742049-0c8c11dc1c9c?w=800',
        'category_id' => $cat3,
        'is_featured' => 1,
        'is_trending' => 1,
        'views' => 1520,
    ],
    [
        'title' => 'Best Buy Memorial Day Sale 2024 Preview',
        'slug' => 'best-buy-memorial-day-2024',
        'excerpt' => 'Everything you need to know about the upcoming Best Buy Memorial Day sale.',
        'content' => '<p>Memorial Day brings amazing tech deals at Best Buy. Here is what to expect and how to prepare...</p><h3>Expected Deals</h3><p>Laptops, TVs, and gaming consoles typically see the biggest discounts.</p>',
        'image' => 'https://images.unsplash.com/photo-1593640403522-8c575d8e42d4?w=800',
        'category_id' => $cat1,
        'is_featured' => 1,
        'views' => 980,
    ],
    [
        'title' => '10 Shopping Mistakes That Cost You Money',
        'slug' => 'shopping-mistakes',
        'excerpt' => 'Avoid these common shopping mistakes to keep more money in your pocket.',
        'content' => '<p>We all make shopping mistakes. Here are the most common ones and how to avoid them...</p><h3>Common Mistakes</h3><ul><li>Not comparing prices</li><li>Shopping without a list</li><li>Ignoring cashback offers</li></ul>',
        'image' => 'https://images.unsplash.com/photo-1472851294608-062f824dda55?w=800',
        'category_id' => $cat3,
        'is_trending' => 1,
        'views' => 1250,
    ],
    [
        'title' => 'Sephora Holiday Gift Guide: Best Sets Under $50',
        'slug' => 'sephora-holiday-gift-guide',
        'excerpt' => 'Perfect gifts for beauty lovers at amazing prices.',
        'content' => '<p>Looking for the perfect beauty gift? Check out these amazing sets under $50...</p><h3>Top Picks</h3><p>Skincare sets, makeup palettes, and fragrance collections make perfect gifts.</p>',
        'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800',
        'category_id' => $cat2,
        'is_trending' => 1,
        'views' => 890,
    ],
    [
        'title' => 'Online vs In-Store Shopping: Which Saves More?',
        'slug' => 'online-vs-instore',
        'excerpt' => 'Compare online and in-store shopping to find the best deals.',
        'content' => '<p>Both online and in-store shopping have their pros and cons. Here is how to decide where to shop...</p><h3>Online Benefits</h3><p>Convenience, wider selection, and easier price comparison.</p>',
        'image' => 'https://images.unsplash.com/photo-1557821552-17196cb6ad1c?w=800',
        'category_id' => $cat2,
        'views' => 750,
    ],
    [
        'title' => 'Black Friday History: How It Started and Evolved',
        'slug' => 'black-friday-history',
        'excerpt' => 'The fascinating story behind America\'s biggest shopping day.',
        'content' => '<p>Black Friday has become the biggest shopping event of the year. Here is how it all began...</p><h3>Origin</h3><p>Black Friday originated in Philadelphia in the 1960s.</p>',
        'image' => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?w=800',
        'category_id' => $cat4,
        'is_featured' => 1,
        'views' => 1100,
    ],
    [
        'title' => 'Essential Cashback Apps Everyone Should Use',
        'slug' => 'cashback-apps',
        'excerpt' => 'These cashback apps can save you hundreds per year.',
        'content' => '<p>Cashback apps are an easy way to save money on purchases you are already making. Here are the best ones...</p><h3>Top Apps</h3><ul><li>Rakuten - Up to 40% cashback</li><li>Ibotta - Grocery rewards</li><li>TopCashback - Best overall rates</li></ul>',
        'image' => 'https://images.unsplash.com/photo-1563013544-018e0c7d1b3d?w=800',
        'category_id' => $cat3,
        'is_trending' => 1,
        'views' => 1680,
    ],
    [
        'title' => 'Wayfair Furniture Guide: Tips for First-Time Buyers',
        'slug' => 'wayfair-furniture-guide',
        'excerpt' => 'Everything you need to know before buying furniture on Wayfair.',
        'content' => '<p>Wayfair offers thousands of furniture options. Here is how to navigate their site and find the best deals...</p><h3>Shopping Tips</h3><p>Use price alerts and shop during sale events for the best prices.</p>',
        'image' => 'https://images.unsplash.com/photo-1555041469-a586c41ea5d4?w=800',
        'category_id' => $cat2,
        'views' => 620,
    ],
];

foreach ($blogs as $blog) {
    $blog['published_at'] = now();
    DB::table('blog_posts')->insert($blog);
}

echo 'Added '.count($blogs)." more blog posts!\n";
