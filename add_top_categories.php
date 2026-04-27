<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$categories = [
    ['name' => 'Food & Delivery', 'slug' => 'food-delivery', 'icon' => 'bi-cup-hot', 'description' => 'Save on food delivery and restaurants.', 'sort_order' => 17],
    ['name' => 'VPN & Security', 'slug' => 'vpn-security', 'icon' => 'bi-shield-lock', 'description' => 'VPN and security software deals.', 'sort_order' => 18],
    ['name' => 'Streaming', 'slug' => 'streaming', 'icon' => 'bi-play-circle', 'description' => 'Netflix, Spotify, and streaming subscriptions.', 'sort_order' => 19],
    ['name' => 'Software', 'slug' => 'software', 'icon' => 'bi-display', 'description' => 'Professional software and apps at discounted prices.', 'sort_order' => 20],
    ['name' => 'Gaming', 'slug' => 'gaming', 'icon' => 'bi-controller', 'description' => 'Video games, consoles, and gaming gear.', 'sort_order' => 21],
    ['name' => 'Flower & Gifts', 'slug' => 'flower-gifts', 'icon' => 'bi-flower1', 'description' => 'Flowers, gifts, and celebration items.', 'sort_order' => 22],
    ['name' => 'Personal Care', 'slug' => 'personal-care', 'icon' => 'bi-emoji-smile', 'description' => 'Personal hygiene and care products.', 'sort_order' => 23],
    ['name' => 'Finance', 'slug' => 'finance', 'icon' => 'bi-cash', 'description' => 'Banking, insurance, and financial services.', 'sort_order' => 24],
    ['name' => 'Education', 'slug' => 'education', 'icon' => 'bi-graduation-cap', 'description' => 'Online courses and educational materials.', 'sort_order' => 25],
    ['name' => 'Dating', 'slug' => 'dating', 'icon' => 'bi-hearts', 'description' => 'Dating apps and services.', 'sort_order' => 26],
    ['name' => 'Mobile Apps', 'slug' => 'mobile-apps', 'icon' => 'bi-phone', 'description' => 'Mobile app subscriptions and in-app purchases.', 'sort_order' => 27],
    ['name' => 'Web Hosting', 'slug' => 'web-hosting', 'icon' => 'bi-cloud', 'description' => 'Domain names, web hosting, and SSL certificates.', 'sort_order' => 28],
    ['name' => 'Exercise', 'slug' => 'exercise', 'icon' => 'bi-dumbbell', 'description' => 'Home gym equipment and fitness gear.', 'sort_order' => 29],
    ['name' => 'Coffee', 'slug' => 'coffee', 'icon' => 'bi-cup-straw', 'description' => 'Coffee subscriptions and accessories.', 'sort_order' => 30],
    ['name' => 'Party Supplies', 'slug' => 'party-supplies', 'icon' => 'bi-party', 'description' => 'Party decorations and supplies.', 'sort_order' => 31],
    ['name' => 'Photo Prints', 'slug' => 'photo-prints', 'icon' => 'bi-camera', 'description' => 'Photo printing services.', 'sort_order' => 32],
    ['name' => 'Wedding', 'slug' => 'wedding', 'icon' => 'bi-people', 'description' => 'Wedding planning and supplies.', 'sort_order' => 33],
    ['name' => 'Luggage', 'slug' => 'luggage', 'icon' => 'bi-briefcase', 'description' => 'Travel bags and luggage sets.', 'sort_order' => 34],
    ['name' => 'Dollar Stores', 'slug' => 'dollar-stores', 'icon' => 'bi-cash-stack', 'description' => 'Coupons for dollar stores.', 'sort_order' => 35],
    ['name' => 'Credit Cards', 'slug' => 'credit-cards', 'icon' => 'bi-credit-card', 'description' => 'Credit card rewards and bonuses.', 'sort_order' => 36],
];

foreach ($categories as $cat) {
    DB::table('categories')->insert($cat);
}

echo 'Added '.count($categories)." more top categories!\n";
