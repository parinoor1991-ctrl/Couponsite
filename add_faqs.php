<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Adding FAQs to all stores...\n\n";

// Clear existing FAQs
App\Models\Faq::truncate();
$sortOrder = 1;

$stores = [
    1 => [
        ['q' => 'How do I find the best Amazon coupons and promo codes?', 'a' => 'Finding the best Amazon coupons is easy with our verified promo codes. Visit our Amazon coupons page regularly for updated deals. We test all codes before publishing. Look for Lightning Deals, Subscribe and Save discounts, and seasonal sales like Prime Day in July and Black Friday in November.'],
        ['q' => 'Does Amazon offer free shipping?', 'a' => 'Amazon offers free shipping on millions of items for Prime members. Non-Prime members get free shipping on orders over 35 dollars. You can also save 5-15% on everyday items with Subscribe and Save. Amazon also offers free shipping on qualifying orders during promotional periods.'],
        ['q' => 'When is Amazon Prime Day 2026?', 'a' => 'Amazon Prime Day typically occurs in mid-July 2026 (usually the third week). This is one of the best times to save, with deals matching or exceeding Black Friday prices. Prime members get early access. Start preparing your wishlist now to maximize savings.'],
        ['q' => 'How do I use an Amazon promo code at checkout?', 'a' => 'To use an Amazon promo code: 1 Add items to your cart, 2 Proceed to checkout, 3 Look for "Gift cards and promotional codes" link, 4 Enter your code and click Apply. Some codes apply automatically. Note: Only one promotional code can be used per order.'],
        ['q' => 'Is Amazon Prime worth the $139 annual fee?', 'a' => 'Yes, if you shop Amazon frequently! Benefits include free two-day shipping, access to Prime Day deals, Prime Video, Prime Music, early access to Lightning Deals, and exclusive discounts. Calculate your savings: if you order just 5 items monthly with free shipping, Prime pays for itself.'],
        ['q' => 'What are Amazon Lightning Deals?', 'a' => 'Lightning Deals are limited-time offers with deep discounts, often 50-80% off. They appear on the "Todays Deals" page and are available for a set time or until sold out. Prime members get 30-minute early access before non-members. Set alerts in the Amazon app to catch the best deals.']
    ],
    2 => [
        ['q' => 'How can I save money at Walmart?', 'a' => 'Save money at Walmart with these tips: 1 Check the weekly ad for Rollbacks, 2 Use Ibotta for grocery rebates, 3 Price match guarantee matches competitors prices, 4 Shop Walmart.com for exclusive online deals, 5 Get free pickup with Store Pickup. Walmart Plus offers free next-day delivery and discounted fuel.'],
        ['q' => 'Does Walmart price match?', 'a' => 'Yes! Walmart price matches competitors including Amazon, Target, and Best Buy. Simply bring the competitors ad or show the price online to a cashier. Price match applies to identical items in stock. Exclusions apply to clearing events, closeouts, and third-party sellers.'],
        ['q' => 'What is Walmart Store Pickup?', 'a' => 'Walmart Store Pickup lets you order online and pick up at the store FREE. Simply add items, select Store Pickup at checkout, choose your store, and schedule a pickup time. You will get notified when your order is ready. No extra fees - this service is completely free!'],
        ['q' => 'Does Walmart have coupons?', 'a' => 'Yes! Walmart accepts manufacturer coupons (found on product packaging) and offers digital coupons in the Walmart app. Clip coupons before shopping - they will automatically apply at checkout. Check the "Coupons" section in the app for current offers.'],
        ['q' => 'When are Walmart biggest sales events?', 'a' => 'Walmarts biggest sales: New Year Sale (January), Spring Into Spring (March), Memorial Day (May), Back to School (August), Black Friday (November), and Holiday deals (December). The best time to shop for electronics is during Black Friday and Pre-Black Friday events.'],
        ['q' => 'What is Walmart Plus and is it worth it?', 'a' => 'Walmart Plus (12.95 dollars per month or 98 dollars per year) offers: FREE next-day delivery, discounted fuel at Walmart stations, early access to deals, mobile scan and go for faster shopping, and Paramount Plus streaming. Worth it if you shop Walmart weekly.']
    ],
    3 => [
        ['q' => 'How do I get Target coupons and deals?', 'a' => 'Get Target deals through: 1 Target Circle (free loyalty program) - earn 1% on purchases, 2 Weekly Target Circle deals, 3 Cartwheel offers (in app), 4 RedCard holders save 5% off everything, 5 Holiday sales events. Download the Target app and join Circle for instant access to deals.'],
        ['q' => 'What is Target RedCard and should I get it?', 'a' => 'Target RedCard is free (debit) or 50 dollars per year (credit). Benefits: 5% off every purchase, free 2-day shipping, extended 30-day returns, and exclusive card member deals. If you spend just 1,000 dollars per year at Target, the 5% savings covers the credit card fee.'],
        ['q' => 'Does Target price match?', 'a' => 'Yes, Target price matches! They match prices from competitors like Amazon, Walmart, and Best Buy. Show the lower price at checkout or call after purchase for a price adjustment. Must be identical item in stock. Target also offers 30-day price adjustments on Target.com purchases.'],
        ['q' => 'When does Target have the best sales?', 'a' => 'Targets best sales: New Year Sale (January), Valentines Day (February), Spring (March-April), Black Friday (November), and Holiday deals (December). Also check for Target Circle Week - their big members-only sale event with huge discounts.'],
        ['q' => 'How does Target Circle work?', 'a' => 'Target Circle is FREE to join! Members earn 1% on every purchase (credited as Target GiftCard). Get access to exclusive deals, birthday gifts, and vote on charity causes. Download the Target app, create your account, and start earning rewards immediately.'],
        ['q' => 'Does Target have free shipping?', 'a' => 'Free shipping on Target.com orders 35 dollars plus for everyone. RedCard members get free 2-day shipping with no minimum. Shipt same-day delivery available in 1,500+ cities for 9.99 dollars per month or 99 dollars per year. Order online or use the Target app.']
    ],
    4 => [
        ['q' => 'How do I find the best Best Buy deals?', 'a' => 'Find the best Best Buy deals at our verified coupons page. Best Buy offers: Daily Deals on homepage, Open Box discounts (up to 50% off), Holiday sales (Presidents Day, Black Friday, Memorial Day), and My Best Buy rewards. Sign up for rewards to earn points.'],
        ['q' => 'What is Best Buy Open Box and is it safe?', 'a' => 'Best Buy Open Box items are like-new products that were opened, returned, or have minor packaging damage. They are tested, certified, and include full warranty. You can save up to 50% off retail price. All open box items include the same warranty as new products!'],
        ['q' => 'Does Best Buy price match?', 'a' => 'Yes! Best Buy matches prices from authorized competitors including Amazon, Walmart, and Costco. Bring proof of lower price (ad or website) to a store or call. Price guarantee applies to identical items in stock. This ensures you always get the best deal.'],
        ['q' => 'When are Best Buys biggest sales?', 'a' => 'Best Buys biggest sales: Presidents Day (February), Spring Sales (March-April), Memorial Day (May), Black Friday (November), and Holiday Deals (December). The best time to buy TVs, laptops, and electronics is during these events.'],
        ['q' => 'What benefits do Best Buy rewards members get?', 'a' => 'My Best Buy rewards (free to join): Earn points on purchases (1 point per dollar), member-exclusive pricing, free shipping on orders 35 dollars plus, early access to sales, and birthday rewards. Elite members get 2-point-per-dollar earning and extended returns.'],
        ['q' => 'Does Best Buy offer free tech support?', 'a' => 'Yes! All Best Buy purchases include free tech support through Geek Squad. They will help with setup, troubleshooting, and repairs. For major appliances and TVs, Best Buy offers free in-home setup and installation. Purchase Protection Plan extends your warranty.']
    ],
    21 => [
        ['q' => 'How do I get Uber discounts?', 'a' => 'Get Uber discounts: 1 First ride promo codes (typically 5-20 dollars off), 2 Uber One membership (9.99 dollars per month) = free delivery plus 5% off rides, 3 Check Uber app for daily deals, 4 Holiday promotions, 5 Our verified promo codes for new and existing users.'],
        ['q' => 'What is Uber One and is it worth it?', 'a' => 'Uber One is 9.99 dollars per month or 99.99 dollars per year. Benefits: Free delivery on Uber Eats orders, 5% off eligible Uber rides, No delivery fees on eats orders, Free pickup at stores. Worth it if you Uber Eats just twice per month!'],
        ['q' => 'How do I use Uber promo codes?', 'a' => 'Using Uber promo codes: 1 Open Uber app, 2 Tap "Wallet", 3 Tap "Add promo code", 4 Enter code and tap "Add". New user codes apply to new accounts only. One code per trip. Some codes have restrictions. Check our coupons for working codes!'],
        ['q' => 'Does Uber have a rewards program?', 'a' => 'Yes - Uber One! It is both a delivery and rides program. Benefits apply to both Uber Rides and Uber Eats. Includes: Free delivery on eats, 5% off rides, and exclusive member pricing. Great value for frequent users of both services. Cancel anytime!'],
        ['q' => 'When are the best Uber promotions?', 'a' => 'Uber promotions: New Year (January), Holiday events (November-December), and Summer are peak deal times. Check the app regularly for "Promos" section. Existing user codes are rarer than new user codes but do appear. Our coupons page always has working codes!'],
        ['q' => 'How much is Uber One membership?', 'a' => 'Uber One: 9.99 dollars per month or 99.99 dollars per year (save 20 dollars!). Benefits: Free Uber Eats delivery, 5% off eligible rides, exclusive deals, No surge pricing during events. Yearly membership is best value!']
    ],
    22 => [
        ['q' => 'How do I find Lyft promo codes?', 'a' => 'Find Lyft promo codes: 1 Check our verified coupons page, 2 Lyft app "Promos" section, 3 Sign up for Lyft emails, 4 Holiday promotions, 5 Refer friends for ride credit. We update our page regularly with working new and existing user codes.'],
        ['q' => 'What is Lyft Pink and is it worth it?', 'a' => 'Lyft Pink is 19.99 dollars per month. Benefits: 15% off all rides, free priority pickup on cancelled rides, cancellation fee waiver, 3% LyftCash bonus on rides, and exclusive offers. Worth it if you ride frequently - the 15% adds up quickly!'],
        ['q' => 'Does Lyft have a rewards program?', 'a' => 'Yes - Lyft Pink! Benefits: 15% off rides, priority pickup when rides cancelled (no fee), free cancellation, 3% back in LyftCash (can use for rides or tips), and exclusive offers. Also free Lyft Pink for healthcare workers!'],
        ['q' => 'How do I use a Lyft promo code?', 'a' => 'Using Lyft promo code: 1 Open Lyft app, 2 Go to "Account", 3 Tap "Promotions", 4 Enter code and tap "Apply". Most codes are for new users only. Some existing user codes available for special promotions. Our coupons page lists working codes!'],
        ['q' => 'When does Lyft have the best promotions?', 'a' => 'Lyft promotions: New Year (January), Back to School (August), Holiday (November-December). Check the app regularly for "Ride Deals" section. Referral codes: Give 3 dollars to new rider, get 3 dollars credit for yourself.'],
        ['q' => 'How much does Lyft cost?', 'a' => 'Lyft pricing: Base fare plus time plus distance. Uses dynamic pricing (surge) during high demand. Budget options: Lyft Shared (cheapest, matches you with others), Lyft Standard (regular car). Premium: Newer cars, more space. Luxury: Premium cars. Compare prices in app!']
    ],
    23 => [
        ['q' => 'How do I get Grubhub discounts?', 'a' => 'Get Grubhub discounts: 1 Grubhub+ membership (9.99 dollars per month) = 10% back in credit, 2 First order promo codes (10-20 dollars off), 3 Daily deals in app, 4 Restaurant-specific deals, 5 Holiday promotions. Our coupons page lists all working codes!'],
        ['q' => 'What is Grubhub+ and is it worth it?', 'a' => 'Grubhub+ is 9.99 dollars per month. Benefits: 10% back in Grubhub credit on every order, free delivery, lower service fees, and special member pricing. Worth it for frequent orderers - the 10% back adds up fast. Cancel anytime.'],
        ['q' => 'Does Grubhub have a rewards program?', 'a' => 'Yes - Grubhub+! The membership IS the rewards program. 10% back in credits on every order equals free food over time. No separate program - simply join and start earning! Credits apply to next order.'],
        ['q' => 'How do I use Grubhub promo codes?', 'a' => 'Using Grubhub promo codes: 1 Add items to cart, 2 Tap "Show More", 3 Tap "Add Promo Code", 4 Enter code and tap Apply. Note: One code per order. Most promo codes are for new users only. Our page has both new and existing user codes!'],
        ['q' => 'When does Grubhub have the best promotions?', 'a' => 'Grubhub promotions: New Year (January), Valentines Day (February), Super Bowl, Holiday (November-December). Also check daily "Deals" in app. Restaurant-specific deals vary. Our coupons page has current working codes! Follow Grubhub on social media.'],
        ['q' => 'Is Grubhub more expensive than ordering directly?', 'a' => 'Sometimes yes, sometimes no - depends on the restaurant. Some restaurants charge higher menu prices on Grubhub than ordering directly. Others keep similar pricing plus offer deals. Check if restaurant has their own website/app for direct ordering. Our coupons help offset fees!']
    ],
    24 => [
        ['q' => 'How do I get DoorDash discounts?', 'a' => 'Get DoorDash discounts: 1 DashPass membership - free delivery plus 10% back, 2 First order promo codes (15-25 dollars off), 3 Weekly promos in app, 4 Holiday specials, 5 Our verified coupons. DashPass pays for itself in just 2-3 orders monthly!'],
        ['q' => 'What is DoorDash DashPass and is it worth it?', 'a' => 'DashPass is 0 dollars per month for the first 4 months, then 9.99 dollars per month. Benefits: Free delivery on orders 12 dollars plus, reduced service fees, and 10% back in credit on pickup orders. Worth it for frequent orderers - free delivery alone saves 2-5 dollars per order!'],
        ['q' => 'Does DoorDash have a rewards program?', 'a' => 'Yes - DashPass! But also: 1 Earn credits for referrals, 2 Check "Deals" in app for restaurant specials, 3 DashPass gives 10% back on pickup. The membership IS the main reward - simple to understand. Cancel anytime if not worth it for you!'],
        ['q' => 'How do I use DoorDash promo codes?', 'a' => 'Using DoorDash promo codes: 1 Add items to cart, 2 Tap "Promo code" link, 3 Enter code, 4 Tap Apply. Most codes are for new users. Some existing user codes available during special events. Our coupons page lists current working codes!'],
        ['q' => 'When are DoorDash biggest promotions?', 'a' => 'DoorDash promotions: New Year (January), Spring (March-April), Summer (July), Holiday (November-December). Check the apps "Deals" section regularly. DashPass first 4 months free for new members. Our page has all working codes!'],
        ['q' => 'How does DoorDash determine prices?', 'a' => 'DoorDash prices: Menu price plus service fee plus delivery fee. Some restaurants inflate menu prices vs ordering directly. Tip: Compare prices! Use 0 delivery DashPass for free delivery, but check if menu prices are higher on DoorDash. Some worth it, others not!']
    ]
];

foreach ($stores as $storeId => $faqs) {
    $order = 1;
    foreach ($faqs as $faq) {
        App\Models\Faq::create([
            'question' => $faq['q'],
            'answer' => '<p>' . $faq['a'] . '</p>',
            'store_id' => $storeId,
            'is_active' => 1,
            'sort_order' => $order++
        ]);
    }
    echo "Added " . count($faqs) . " FAQs to store $storeId\n";
}

echo "\nTotal FAQ count: " . App\Models\Faq::count() . "\nDone!";