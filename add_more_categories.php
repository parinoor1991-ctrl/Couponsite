<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Add more categories
$categories = [
    ['name' => 'Grocery', 'slug' => 'grocery', 'icon' => 'bi-cart', 'description' => 'Save on groceries and everyday essentials from top supermarkets.', 'sort_order' => 7],
    ['name' => 'Health', 'slug' => 'health', 'icon' => 'bi-heart-pulse', 'description' => 'Health and wellness products at unbeatable prices.', 'sort_order' => 8],
    ['name' => 'Travel', 'slug' => 'travel', 'icon' => 'bi-airplane', 'description' => 'Flight deals, hotel discounts, and travel packages.', 'sort_order' => 9],
    ['name' => 'Pet Supplies', 'slug' => 'pet-supplies', 'icon' => 'bi-heart', 'description' => 'Food, toys, and treats for your furry friends.', 'sort_order' => 10],
    ['name' => 'Books', 'slug' => 'books', 'icon' => 'bi-book', 'description' => 'Discounts on bestsellers, textbooks, and e-books.', 'sort_order' => 11],
    ['name' => 'Automotive', 'slug' => 'automotive', 'icon' => 'bi-car-front', 'description' => 'Car parts, accessories, and maintenance supplies.', 'sort_order' => 12],
    ['name' => 'Office Supplies', 'slug' => 'office-supplies', 'icon' => 'bi-paperclip', 'description' => 'Office equipment, stationery, and business essentials.', 'sort_order' => 13],
    ['name' => 'Baby & Kids', 'slug' => 'baby-kids', 'icon' => 'bi-balloon', 'description' => 'Everything for babies and kids - clothing, toys, and more.', 'sort_order' => 14],
    ['name' => 'Jewelry', 'slug' => 'jewelry', 'icon' => 'bi-gem', 'description' => 'Stunning jewelry and accessories at great prices.', 'sort_order' => 15],
    ['name' => 'Music & Instruments', 'slug' => 'music-instruments', 'icon' => 'bi-music-note', 'description' => 'Musical instruments, gear, and accessories.', 'sort_order' => 16],
];

foreach ($categories as $cat) {
    DB::table('categories')->insert($cat);
}

echo 'Added '.count($categories)." more categories!\n";
