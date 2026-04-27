<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Redoing ALL stores with proper word counts...\n\n";

function updateStore($id, $name, $desc, $history, $brand, $products, $seasonal, $more) {
    $s = App\Models\Store::find($id);
    $s->description = $desc;
    $s->history = $history;
    $s->brand_info = $brand;
    $s->products_info = $products;
    $s->seasonal_deals = $seasonal;
    $s->additional_description = $more;
    $s->save();
    echo "$name done\n";
}

// Walmart (2)
updateStore(2, 'Walmart', 
    '<h3>Walmart Coupons and Promo Codes for Savings</h3><p>Walmart is Americas largest retailer offering everyday low prices on millions of products in-store and online. Shop verified Walmart promo codes, rollback deals, and clearance savings to save big on groceries, electronics, household essentials, and more.</p>',
    '<h3>Walmart History: From One Store to Retail Giant</h3><p>Founded by Sam Walton in 1962 in Rogers, Arkansas, Walmart started as a single discount store and grew into the worlds largest retailer. With over 4,600 U.S. stores and strong online presence, Walmart serves 140 million weekly shoppers.</p>',
    '<h3>Walmart Brand: Everyday Low Prices and Services</h3><p>Walmart offers low prices on groceries, electronics, clothing, home goods, pharmacy, and more. Walmart Plus members ($12.95/month) get free next-day delivery, discounted fuel, early access to deals, and mobile scan and go shopping.</p>',
    '<h3>Walmart Products: Top Categories and Best Sellers</h3><p>Shop Walmart for groceries, electronics including Apple, Samsung, Sony, LG TVs. Find Great Value and Mainstays brands, clothing for the whole family, home furniture, kitchen appliances, garden supplies, automotive parts, health and beauty products, toys, and party supplies.</p>',
    '<h3>Walmart Seasonal Deals and Coupons Calendar 2026</h3><p>Walmart runs exciting sales events year-round. Heres your calendar for maximum savings.</p><h4>Monthly Sales</h4><ul><li><strong>January:</strong> New Year Sale - Up to 50% off fitness and holiday clearance</li><li><strong>February:</strong> Valentines Day - Up to 40% off gifts and flowers</li><li><strong>March:</strong> Spring Into Spring - Garden and outdoor deals</li><li><strong>April:</strong> Easter Sale - Chocolate, baskets, spring fashion</li><li><strong>May:</strong> Memorial Day - Outdoor furniture and grills</li><li><strong>June:</strong> Summer Kickoff - Pool supplies and outdoor toys</li><li><strong>July:</strong> Independence Day - Party supplies and summer deals</li><li><strong>August:</strong> Back to School - Tech, supplies, dorm essentials</li><li><strong>September:</strong> Fall Festival - Home refresh and decor</li><li><strong>October:</strong> Halloween - Costumes, candy, decorations</li><li><strong>November:</strong> Black Friday - Early holiday deals</li><li><strong>December:</strong> Holiday Price-Match - Gift savings</li></ul><h4>Weekly Specials</h4><p>Walmart rotates weekly specials called Rollbacks and Special Buys. Check the weekly ad every Sunday for new deals. Weekend events feature doorbusters. Clearance section offers 30-70% off year-round.</p><h4>Walmart Plus Benefits</h4><ul><li>Free next-day delivery</li><li>Discounted fuel at stations</li><li>Early access to deals</li><li>Mobile scan and go</li><li>Paramount Plus included</li></ul><h4>Savings Tips</h4><ul><li>Use Ibotta for grocery rebates</li><li>Price match guarantee</li><li>Coupons in app stack with sales</li><li>Shop early morning for fresh clearance</li></ul>',
    '<h3>Why Choose Walmart? Shopping Benefits</h3><p>Walmart combines everyday low prices with convenience. Shop in-store, online, or use curbside pickup. Walmart Plus delivers extra savings.</p>'
);

// Target (3)
updateStore(3, 'Target',
    '<h3>Target Coupons and Promo Codes for Discounts</h3><p>Target is Americas favorite discount retailer, offering trend-right products at affordable prices. Shop Target promo codes, Circle deals, and weekly specials to maximize savings on fashion, home decor, and essentials.</p>',
    '<h3>Target History: Expect More. Pay Less.</h3><p>Target began in 1962 as a division of Dayton Company in Minneapolis. Founded by George Dayton, the first Target opened in Roseville, Minnesota. Over 1,900 stores later, Target is known for Expect More. Pay Less. promise.</p>',
    '<h3>Target Brand: Style and Value Combined</h3><p>Target delivers trend-right style at undercut prices. Target Circle members earn 1% on purchases and get exclusive deals. RedCard offers 5% off every purchase. Shop food, beauty, electronics, furniture, and kids toys.</p>',
    '<h3>Target Products: Top Categories</h3><p>Browse Target for electronics from Apple, Samsung, Sony. Find trendy fashion for men, women, kids. Shop home furniture, kitchen items, decor. Explore groceries, beverages, snacks. Popular: AirPods, KitchenAid, Funko Pop.</p>',
    '<h3>Target Seasonal Deals and Coupons 2026</h3><p>Target runs amazing sales events throughout the year.</p><h4>Monthly Sales</h4><ul><li><strong>January:</strong> New Year Sale - Up to 50% off fitness</li><li><strong>February:</strong> Valentine - Up to 40% off gifts</li><li><strong>March:</strong> Spring Decor - Up to 30% off home</li><li><strong>April:</strong> Easter - Baskets and spring fashion</li><li><strong>May:</strong> Memorial Day - Outdoor furniture</li><li><strong>June:</strong> Fathers Day - Grills and gadgets</li><li><strong>July:</strong> Independence Day - Party supplies</li><li><strong>August:</strong> Back to School - Tech and supplies</li><li><strong>September:</strong> Fall Refresh - Home and fashion</li><li><strong>October:</strong> Halloween - Costumes and decor</li><li><strong>November:</strong> Black Friday - Doorbusters</li><li><strong>December:</strong> Holiday - Last-minute gifts</li></ul><h4>Target Circle Benefits</h4><ul><li>Earn 1% on every purchase</li><li>Member-exclusive prices</li><li>Birthday gifts</li><li>Early access to sales</li></ul>',
    '<h3>Why Shop Target? Key Benefits</h3><p>Target combines trend-right style with affordable prices. Shop exclusive designer collaborations and everyday essentials.</p>'
);

// Best Buy (4)
updateStore(4, 'Best Buy',
    '<h3>Best Buy Coupons and Promo Codes for Electronics</h3><p>Best Buy is Americas top consumer electronics retailer, offering the latest tech at competitive prices. Shop verified coupons, member deals, and clearance on TVs, laptops, appliances, and gadgets.</p>',
    '<h3>Best Buy History: From Sound of Music to Tech Leader</h3><p>Founded in 1966 as Sound of Music in St. Paul, Minnesota, Best Buy transformed into the electronics giant of today. Rebranded in 1983, now over 1,000 U.S. stores offer Apple, Samsung, Sony with expert service.</p>',
    '<h3>Best Buy Brand: Tech Authority</h3><p>Best Buy offers latest electronics, appliances, tech accessories. My Best Buy members earn points on purchases. Price match guarantee matches any competitor. Geek Squad provides professional setup and repairs.</p>',
    '<h3>Best Buy Products: Top Categories</h3><p>Browse Best Buy for Apple MacBooks, iPhones, Samsung TVs, Sony PlayStation, Microsoft Xbox, LG appliances, Dyson vacuums, Bose speakers. Find computers, headphones, cameras, drones, video games.</p>',
    '<h3>Best Buy Seasonal Deals and Coupons 2026</h3><p>Best Buy features major sales events throughout the year.</p><h4>Monthly Sales</h4><ul><li><strong>January:</strong> New Year Tech - Holiday clearance up to 50%</li><li><strong>February:</strong> Presidents Day - TVs and laptops</li><li><strong>March:</strong> Spring Cleaning - Small appliances</li><li><strong>April:</strong> Spring Entertainment - TVs and audio</li><li><strong>May:</strong> Memorial Day - Home theater</li><li><strong>June:</strong> Fathers Day - Tech gifts</li><li><strong>July:</strong> Big Summer - Computing and tablets</li><li><strong>August:</strong> Back to Tech - Student discounts</li><li><strong>September:</strong> Labor Day - Smart home</li><li><strong>October:</strong> Early Holiday - Doorbusters begin</li><li><strong>November:</strong> Black Friday - Biggest tech deals</li><li><strong>December:</strong> Holiday Deal Days - Gifts</li></ul><h4>My Best Buy Benefits</h4><ul><li>1 point per dollar spent</li><li>Member exclusive pricing</li><li>Early access to sales</li><li>Free shipping over $35</li></ul>',
    '<h3>Why Choose Best Buy? Tech Shopping</h3><p>Best Buy offers expert service and competitive prices on all electronics. Price match guarantee ensures best deals.</p>'
);

echo "\n===== STORES 2-4 DONE =====\n";