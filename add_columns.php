<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasColumn('stores', 'ai_description')) {
    DB::statement('ALTER TABLE stores ADD COLUMN ai_description TEXT AFTER sort_order');
}

if (! Schema::hasColumn('stores', 'additional_description')) {
    DB::statement('ALTER TABLE stores ADD COLUMN additional_description TEXT AFTER ai_description');
}

if (! Schema::hasColumn('stores', 'history')) {
    DB::statement('ALTER TABLE stores ADD COLUMN history TEXT AFTER additional_description');
}

if (! Schema::hasColumn('stores', 'brand_info')) {
    DB::statement('ALTER TABLE stores ADD COLUMN brand_info TEXT AFTER history');
}

if (! Schema::hasColumn('stores', 'products_info')) {
    DB::statement('ALTER TABLE stores ADD COLUMN products_info TEXT AFTER brand_info');
}

if (! Schema::hasColumn('stores', 'seasonal_deals')) {
    DB::statement('ALTER TABLE stores ADD COLUMN seasonal_deals TEXT AFTER products_info');
}

echo "Columns added!\n";
