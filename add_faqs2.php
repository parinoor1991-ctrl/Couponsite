<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Adding FAQs for all remaining stores...\n\n";

$stores = [
    // Sephora (7)
    [
        ['q' => 'How do I get the best deals at Sephora?', 'a' => 'Save at Sephora: 1 Join Beauty Insider (FREE) - earn points on purchases, 2 Check Sales and Offers page for discounts, 3 Shop Spring Sale events, 4 Use Rouge VIP access for 20% off, 5 Subscribe and Save saves 15%. Our verified coupons page has the latest working codes!'],
        ['q' => 'What is Sephora Beauty Insider and is it worth it?', 'a' => 'Beauty Insider is FREE to join! Benefits by tier: Insider (free): earn points, birthday gift. VIB (350 dollars per year): 10% Rouge discount, early access. Rouge (1,000 dollars per year): 20% Rouge discount, early access to sales, free shipping. Most shoppers save enough to justify VIB/Rouge status!'],
        ['q' => 'Does Sephora have free shipping?', 'a' => 'FREE shipping on orders 50 dollars plus for Beauty Insiders. Non-members get free shipping on orders 100 dollars plus. Rouge members get free shipping always. Use code FREESHIP with any order. Sephora also offers free in-store and Store Pickup.'],
        ['q' => 'When are Sephoras biggest sales?', 'a' => 'Sephoras biggest sales: Spring Sale (April), Summer Vibes (July), Black Friday (November), and Holiday Gift Sets (December). The Spring Sale offers up to 50% off beauty essentials. Holiday Gift Sets offer the best value on premium brands.'],
        ['q' => 'How do I use Sephora promo codes?', 'a' => 'Using Sephora promo codes: 1 Copy your code, 2 Go to checkout, 3 Enter in Promo Code box, 4 Click Apply. Note: Some codes are online-only, in-store only, or product-specific. Check our coupons page for working codes!'],
        ['q' => 'What beauty products should I try from Sephora?', 'a' => 'Top-rated Sephora products: SkinCare: La Mer, Drunk Elephant, Glow Recipe. Makeup: Fenty Beauty, Rare Beauty, Urban Decay. Fragrance: Yves Saint Laurent, Tom Ford. Check Best Sellers and reviews for guidance. Samples available in-store!']
    ],
    // Home Depot (8)
    [
        ['q' => 'How do I save money at Home Depot?', 'a' => 'Save at Home Depot: 1 Check weekly ads for sales, 2 Pro Xtra rewards (free) for members-only deals, 3 Military discount (10%) with ID, 4 Price match competitors, 5 Shop clearance section for up to 70% off, 6 Use our verified coupons. Register for Pro Xtra today!'],
        ['q' => 'Does Home Depot offer a military discount?', 'a' => 'Yes! 10% off for active duty, veterans, and their immediate families. Discount applies to most regularly priced items. Show valid military ID or VA card at stores. Online: Verify through SheerID during checkout. This discount makes Home Depot very affordable!'],
        ['q' => 'What is Home Depot Pro Xtra?', 'a' => 'Pro Xtra is FREE for everyone! Benefits: Pro Xtra member pricing (special deals), priority scheduling for deliveries, extended receipts (1 year), and product protection. For pros: Volume discounts, dedicated support, and business loans. Join at homedepot.com or in-store!'],
        ['q' => 'Does Home Depot rent tools?', 'a' => 'Yes! Home Depot rents tools at all store locations. Rent: carpet cleaners (25 dollars per day), pressure washers, chainsaws, ladders, and more. Daily and weekly rates available. Rent online or call ahead to reserve. Great for one-time DIY projects!'],
        ['q' => 'When does Home Depot have the best sales?', 'a' => 'Home Depots best sales: Presidents Day (February), Spring Kickoff (March-April), Memorial Day (May), Fathers Day (June), July 4th, and Black Friday (November). Check for seasonal clearance after each holiday.'],
        ['q' => 'Does Home Depot offer free delivery?', 'a' => 'Free standard delivery on orders 45 dollars plus. Large items (appliances, lumber) may have delivery fees. Schedule delivery at your convenience. Express delivery available for additional fee. Pro Xtra members get priority scheduling.']
    ],
    // Lowes (9)
    [
        ['q' => 'How do I save money at Lowes?', 'a' => 'Save at Lowes: 1 MyLowe rewards program (free), 2 Military discount (10%), 3 Price match guarantee, 4 Shop seasonal sales, 5 Clearance deals up to 70% off, 6 Use our verified coupon codes. Sign up for MyLowe for personalized offers!'],
        ['q' => 'Does Lowes have a military discount?', 'a' => 'Yes! 10% off for all veterans, active military, and their families. Discount available in stores and online. Verify eligibility through SheerID online or show military ID in store. This discount makes Lowes very affordable!'],
        ['q' => 'What is Lowes MyLowe rewards?', 'a' => 'MyLowe is FREE to join! Benefits: Earn points on purchases (1 point per dollar), exclusive member-only offers, birthday surprises, and project planning tools. Points redeem for reward cards. Sign up at lowes.com or download the app.'],
        ['q' => 'Does Lowes price match?', 'a' => 'Yes! Lowes matches prices from competitors including Home Depot, Amazon, and Menards. Bring proof of lower price to a cashier. Price match applies to identical items in stock. Also offers 30-day price adjustment if you find a lower price after purchasing.'],
        ['q' => 'When are Lowes biggest sales?', 'a' => 'Lowes biggest sales: Presidents Day (February), Spring Into Garden (March-April), Memorial Day (May), Fathers Day (June), Black Friday (November), and Holiday Sales (December). Best time to buy appliances and outdoor furniture.'],
        ['q' => 'Does Lowes offer free delivery?', 'a' => 'Free delivery on orders 45 dollars plus. Same-day and next-day delivery available in many areas (fees apply). In-store pickup is FREE - order online and pick up at curbside or inside. Large appliance delivery includes setup and removal.']
    ],
    // Costco (10)
    [
        ['q' => 'Is Costco membership worth it?', 'a' => 'Yes! Costco membership (60 dollars per year Gold Star, 120 dollars per year Executive) offers: 1 2% back on purchases (up to 1,000 dollars per year), 2 Extra savings on travel and insurance, 3 Generous return policy, 4 Wholesale prices 10-40% below retail. Most families save hundreds yearly!'],
        ['q' => 'How do I find Costco deals and coupons?', 'a' => 'Find Costco deals: 1 Check the Costco Services page in warehouse, 2 Costco.com Deals section, 3 Coupon booklet in mail and email, 4 Executive members get special coupons. Also check: Instant Savings (in-store only), seasonal sales.'],
        ['q' => 'Does Costco have an online shop?', 'a' => 'Yes! Costco.com offers the full warehouse selection online plus exclusive deals. Members get 2% back on Costco.com purchases. Free shipping on most items 75 dollars plus. Use code CIRCLE15 for rotating discounts. Non-members can view prices but need membership to purchase.'],
        ['q' => 'What is Costcos return policy?', 'a' => 'Costco has an extremely generous return policy: Electronics: 90 days (TVs, computers, etc.). Everything else: Unlimited - return anytime for full refund. No receipt needed (they look up your purchase). Membership refunded anytime if unsatisfied. Best in retail!'],
        ['q' => 'Does Costco accept competitors coupons?', 'a' => 'No, Costco does not accept manufacturer coupons or competitor coupons. However, they offer their own Coupon Booklet with valuable savings. Check the booklet in the warehouse front or your email for current offers. Members get access to special Instant Savings!'],
        ['q' => 'How much is Costco membership?', 'a' => 'Costco membership options: Gold Star (60 dollars per year) - personal membership. Gold Star Executive (120 dollars per year) - 2% back on purchases (up to 1,000 dollars per year), 2% reward on Costco and Costco Travel. Business (60 dollars per year). Executive pays for itself!' ]
    ],
    // CVS (11)
    [
        ['q' => 'How do I save money at CVS?', 'a' => 'Save at CVS: 1 ExtraBucks rewards program - earn on purchases, 2 Weekly circular for sales, 3 Checkout 55+ digital coupons, 4 CarePass (6 dollars per month) for free shipping plus 10% off, 5 Sign up for ExtraBucks emails. ExtraBucks redeem like cash!'],
        ['q' => 'What is CVS ExtraBucks?', 'a' => 'ExtraBucks is CVS rewards currency. Earn ExtraBucks by purchasing participating products. Redeem like cash on your next purchase (any item). Example: Buy 30 dollars of featured products, earn 10 ExtraBucks to use next time. Its basically free money!'],
        ['q' => 'What is CVS CarePass?', 'a' => 'CarePass is CVS membership: 6 dollars per month or 60 dollars per year. Benefits: FREE 1-2 day shipping on most orders, 10% off most prescriptions, 20% off CVS Health brand, and 10% off beauty purchases. If you fill prescriptions, CarePass pays for itself!'],
        ['q' => 'Does CVS have digital coupons?', 'a' => 'Yes! CVS has 100+ digital coupons. Sign up at CVS.com or download the app, clip coupons you want, and they automatically apply at checkout. No paper needed! You can save 10-20 dollars per visit by clipping coupons before shopping.'],
        ['q' => 'Can I transfer prescriptions to CVS?', 'a' => 'Yes, its free! Call your new CVS or call the old pharmacy to transfer. Or: Bring your prescription bottles to any CVS and they will handle it. CVS offers: 90-day supplies at better pricing, automatic refills, text reminders, and pharmacist consultations.'],
        ['q' => 'When are CVS biggest sales?', 'a' => 'CVS biggest sales: New Year (January) - wellness deals, Valentines Day (February) - beauty gifts, Spring Cleaning (March-April) - household essentials, Back to School (August) - health essentials, Black Friday (November) - beauty and wellness. Check weekly circular!']
    ],
    // Walgreens (12)
    [
        ['q' => 'How do I save money at Walgreens?', 'a' => 'Save at Walgreens: 1 Balance Rewards program (free), 2 Weekly Ad for sales, 3 Digital coupons online, 4 Walgreens Cash (store credit), 5 24-hour sales events. Balance Rewards: Earn points on purchases, redeem for 5, 10, 20 dollar rewards. Join free!'],
        ['q' => 'What is Walgreens Balance Rewards?', 'a' => 'Balance Rewards is Walgreens FREE rewards program. Earn: 1 point per dollar spent, 500 points equals 5 dollar reward. Bonus points on select products. Redeem points for savings on future purchases. Members get: Birthday gift, exclusive deals, and 10% off coupon quarterly.'],
        ['q' => 'Does Walgreens have digital coupons?', 'a' => 'Yes! Walgreens offers digital coupons at Walgreens.com/coupons and in the app. Browse, clip, and they automatically apply at checkout. Weekly deals, store coupons, and manufacturer coupons available. You can save 5-15 dollars weekly by clipping before shopping!'],
        ['q' => 'Can I transfer prescriptions to Walgreens?', 'a' => 'Yes, free! Request transfer at any Walgreens or call 1-800-409-9509. Provide your prescription info and they will handle the transfer. Benefits at Walgreens: 90-day supplies, automatic refills, drive-thru pharmacy, and 24-hour locations.'],
        ['q' => 'Does Walgreens have a rewards program?', 'a' => 'Balance Rewards is Walgreens FREE program. Earn 1 point per dollar spent. 500 points equals 5 dollar reward. Bonus points on select products. Earn extra during promotional periods. Download the app to track points and view rewards. Members also get 10% off coupon quarterly!'],
        ['q' => 'When are Walgreens biggest sales?', 'a' => 'Walgreens best sales: New Year Sale (January) - wellness deals, Valentines Day (February) - beauty gifts, Spring (March-April) - allergy and cleaning, Back to School (August) - health essentials, Black Friday (November) - beauty and wellness. Check weekly ad!']
    ],
    // Wayfair (13)
    [
        ['q' => 'How do I find the best Wayfair deals?', 'a' => 'Find Wayfair deals: 1 Check Way Day sales events (biggest deals), 2 Sign up for emails for exclusive offers, 3 Shop clearance section, 4 Use our verified coupon codes, 5 Price match guarantee. Wayfair offers everyday low prices plus seasonal sales. Sign up for notifications!'],
        ['q' => 'Does Wayfair have free shipping?', 'a' => 'Yes! Free shipping on most orders over 35 dollars. Wayfair Plus members (free) get free shipping on everything. Furniture and large items may have delivery fees based on location. Premium delivery and assembly available for additional fee.'],
        ['q' => 'What is Wayfairs return policy?', 'a' => 'Wayfair has a generous return policy: Most items can be returned within 30 days for full refund. Item must be in original condition with packaging. Return shipping may be free for damaged or wrong items. Large furniture: 30-day returns. Extended holiday returns through January 31.'],
        ['q' => 'What is Way Day at Wayfair?', 'a' => 'Way Day is Wayfairs biggest sale event, typically held quarterly (may vary). Offers can include 50-70% off furniture, decor, and more. Only available for 48 hours. Sign up for Wayfair emails to get early access. This is the best time of year to buy big furniture!'],
        ['q' => 'Does Wayfair have a rewards program?', 'a' => 'Wayfair Plus is FREE! Benefits: Free shipping on everything, early access to sales, exclusive member pricing, and extended returns. Sign up at Wayfair.com/Plus. No purchase required to join. Members also get special Way Day early access. Completely free - sign up today!'],
        ['q' => 'Is Wayfair furniture good quality?', 'a' => 'Wayfair quality varies by brand. Tips for quality: Read reviews (filter by 4-5 stars), check furniture dimensions carefully, look for solid wood vs particleboard, and check return policy. Higher-priced items generally better quality. Brands like Wrought Studio have good reviews.']
    ],
    // Adidas (15)
    [
        ['q' => 'How do I find the best Adidas deals?', 'a' => 'Find the best Adidas deals: 1 Check the Sale section on Adidas.com, 2 Join adiClub for points and exclusive access, 3 Shop Black Friday and Memorial Day sales, 4 Check outlet stores for deeper discounts, 5 Use our verified coupon codes. adiClub members get early access!'],
        ['q' => 'What is adiClub and is it worth it?', 'a' => 'adiClub is FREE to join! Benefits: Earn points on every purchase (1 point per dollar), free shipping on all orders, access to member-only releases, and birthday gifts. 1 dollar equals 1 point. 500 points equals 10 dollar reward. Points never expire. Join at adiClub.com!'],
        ['q' => 'Does Adidas have free shipping?', 'a' => 'YES for adiClub members! Free shipping on all orders. Non-members: Free standard shipping on orders 50 dollars plus. Express shipping available for 8 dollars. Returns are always free for all customers. Join adiClub (free) to get free shipping on every order!'],
        ['q' => 'When are Adidas biggest sales?', 'a' => 'Adidas biggest sales: Black Friday (November) - up to 50% off sitewide, Memory Day Sale (May) - summer kicks, adiClub Week (various) - member exclusive deals. The outlet shop has permanent discounts up to 60% off. Check our coupons page for working promo codes!'],
        ['q' => 'How do I find my Adidas size?', 'a' => 'Use Adidas size guide: Size charts available on every product page. Measure foot length in cm, compare to chart. Note: Adidas sizing may differ from other brands. Read reviews for fit notes (some run small or wide). Wide options available in many styles.'],
        ['q' => 'What are the best selling Adidas shoes?', 'a' => 'Top-selling Adidas: Sneakers: Ultraboost (running), Stan Smith (lifestyle), Superstar (classic). Performance: Alphaboost, Boston. Basketball: D Rose, Dame. Originals: Samba, Gazelle. For running, Ultraboost has excellent cushioning. For lifestyle, Stan Smith is timeless.']
    ],
    // GameStop (16)
    [
        ['q' => 'How do I save money at GameStop?', 'a' => 'Save at GameStop: 1 PowerUp Rewards (free) for points, 2 Trade in games for store credit, 3 Pre-owned deals up to 50% off, 4 Weekly deals circular, 5 PowerUp Pro (15 dollars per year) for 10% back and early access. Our coupons page has working codes!'],
        ['q' => 'What is GameStop PowerUp Rewards?', 'a' => 'PowerUp Rewards is FREE to join! Benefits: Earn points on purchases, member-only deals, free birthday gift. PowerUp Pro (15 dollars per year): 10% back in rewards, early access to new releases, 10% more on trades. Membership pays for itself if you buy 4+ games per year.'],
        ['q' => 'Does GameStop trade in games?', 'a' => 'YES! GameStop buys and sells pre-owned games. Trade in old games for instant store credit (or cash in some cases). Pro members get 10% more trade-in value. Check trade values online or in-store. Great way to fund new game purchases! Trade values vary by popularity.'],
        ['q' => 'When are GameStops biggest sales?', 'a' => 'GameStops biggest sales: Black Friday (November) - best game deals, Spring Sale (March-April), Summer Sale (June-August), and Holiday Deals (December). Also check weekly deals circular. Pre-owned games are always 20-50% off retail. Sign up for emails!'],
        ['q' => 'Should I buy new or used games at GameStop?', 'a' => 'Both options available: New: Full price, includes all DLC codes, full warranty. Pre-owned: 20-50% cheaper, tested and cleaned, 90-day warranty. Pre-owned great for single-player games. New better for online multiplayer with active codes. Both are safe!'],
        ['q' => 'Does GameStop pre-owned come with warranty?', 'a' => 'YES! All pre-owned games include a 90-day warranty. If it does not work, return for exchange or refund. Games are tested, cleaned, and certified. Pre-owned accessories also include warranty. Buy with confidence!']
    ],
    // Old Navy (17)
    [
        ['q' => 'How do I find the best Old Navy deals?', 'a' => 'Find Old Navy deals: 1 Sign up for Navyist rewards (FREE), 2 Check weekly deals online and in-store, 3 Shop semi-annual Super Cash events, 4 Family and Friends sales, 5 Use our verified coupon codes. Navyist members get early access!'],
        ['q' => 'What is Navyist rewards?', 'a' => 'Navyist Rewards is FREE to join! Benefits: Earn points on every purchase, free birthday gift (reward), exclusive access to sales, and easy rewards redemption. 100 points equals 1 dollar reward. Points never expire as long as you shop once a year. Join online!'],
        ['q' => 'When are Old Navys biggest sales?', 'a' => 'Old Navys biggest sales: Super Cash (January and June) - earn 10-20 dollar rewards, Memorial Day (May), Black Friday (November), and Holiday Sales (December). Super Cash events are the best time to stock up on basics. Check our deals page!'],
        ['q' => 'Does Old Navy have free shipping?', 'a' => 'YES for Navyist Rewards members! Free shipping on all orders 50 dollars plus. Non-members: Free standard shipping on orders 75 dollars plus. Members also get free pickup in store. Express shipping available. Join Navyist (free) to get free shipping on every order!'],
        ['q' => 'What is Old Navys return policy?', 'a' => 'Old Navy has a generous return policy: 40 days for unworn items with receipt. After 40 days, exchanges only. No receipt: Store credit at lowest price in last 40 days. Items must have tags. Returns by mail or in any Old Navy store. Extended holiday returns January 31.'],
        ['q' => 'What are the best selling items at Old Navy?', 'a' => 'Best-selling Old Navy items: Bralettes (super comfortable), Denim (great fit for prices), Yoga Pants (work and workout), T-shirts (basic tees), and Dresses (casual and work). Old Navy offers excellent value for everyday basics and trendy pieces!']
    ],
    // Gap (18)
    [
        ['q' => 'How do I save money at Gap?', 'a' => 'Save at Gap: 1 Join GapCash rewards (free), 2 Shop Gap Factory Outlet for deepest discounts, 3 Check weekly deals, 4 Use our verified coupon codes, 5 Family discounts available. GapCash members earn 5 dollars for every 50 dollars spent!'],
        ['q' => 'What is GapCash rewards?', 'a' => 'GapCash (formerly Gap Beyond) is FREE to join! Benefits: Earn GapCash (5 dollars for every 50 dollars spent), 30-day early access to sales, free shipping on orders 50 dollars plus, and free birthday gift. Sign up at Gap.com. Points never expire!'],
        ['q' => 'Does Gap have a rewards program?', 'a' => 'YES - GapCash! FREE to join. Earn 5 dollars GapCash for every 50 dollars spent. Valid for 30 days. 30-day early access to sales. Free shipping on 50 dollar plus orders. Free birthday gift (usually 10 dollar reward). Join at Gap.com. This makes every purchase more rewarding!'],
        ['q' => 'When are Gaps biggest sales?', 'a' => 'Gaps biggest sales: New Year Sale (January), Presidents Day (February), Memorial Day (May), Black Friday (November), and Holiday Sales (December). Also check Gap Factory for outlet deals year-round. Shop our verified coupons for additional savings!'],
        ['q' => 'Whats the difference between Gap and Gap Factory?', 'a' => 'Gap: Full-price, newest styles, regular retail pricing. Gap Factory: Outlet store, deeply discounted prices (often 30-70% off), older styles and overstock. Factory items marked Gap Factory vs Gap. Both are authentic Gap products! Factory has the best deals.'],
        ['q' => 'Does Gap offer free shipping?', 'a' => 'YES for members! Free shipping on orders 50 dollars plus for GapCash members. Non-members: Free standard shipping on orders 100 dollars plus. Express shipping available. Gap Factory: Free shipping on orders 75 dollars plus. Join GapCash (free) for free shipping!']
    ],
    // H&M (19)
    [
        ['q' => 'How do I find H&M deals?', 'a' => 'Find H&M deals: 1 Sign up for H&M Member (free), 2 Check the Sale section, 3 Shop MEM Days events, 4 Use our verified coupon codes, 5 Download H&M app for exclusive offers. Members get 10% off first purchase - sign up today!'],
        ['q' => 'What is H&M Member program?', 'a' => 'H&M Member is FREE to join! Benefits: Earn points on purchases (1 point per dollar), exclusive access to sales, free standard shipping, and birthday rewards. 300 points equals 10 dollar reward. Download the H&M app to join. Points accumulate toward rewards!'],
        ['q' => 'Does H&M have free shipping?', 'a' => 'YES for members! Free standard shipping on all orders for H&M Members. Non-members: Free shipping on orders over 40 dollars. Express shipping available. H&M Members also get early access to sales. Join the free member program!'],
        ['q' => 'When are HM biggest sales?', 'a' => 'HMs biggest sales: MEM Days (big events), Black Friday (November) - up to 50% off, Semi-Annual Sale (January/February), and Holiday Sale (December). New Collection pieces go on sale ~6 weeks after release. Shop smart by buying at full price then waiting for sales!'],
        ['q' => 'What is H&Ms return policy?', 'a' => 'H&M has a generous return policy: 30 days with receipt for full refund. Returns by mail or in-store. Item must be unworn with tags attached. Return form included in package. No receipt: Exchange or store credit at current price. Extended to 60 days for holiday purchases.'],
        ['q' => 'Does H&M run small?', 'a' => 'H&M sizing varies. Check size guides online. European sizing may differ from US. Tip: Read reviews for fit notes. Items labeled Loose Fit run larger. Those marked Regular Fit are true to size. Orders over 40 dollars get free shipping - try multiple sizes risk-free!']
    ],
    // Zara (20)
    [
        ['q' => 'How do I find the best Zara deals?', 'a' => 'Find Zara deals: 1 Check our verified coupons page, 2 Browse the Sale section on Zara.com, 3 Sign up for emails, 4 Download the Zara app for notifications. Zara has sales but at lower discount levels than other stores - typically 30% off in sales.'],
        ['q' => 'Does Zara have free shipping?', 'a' => 'Yes! Standard shipping: Free on orders over 35 dollars (Europe, similar in US). Express shipping available for a fee. In-store pickup is FREE. Order online and pick up at your local Zara store - no shipping fees. Check our coupons for special shipping offers!'],
        ['q' => 'When are Zaras biggest sales?', 'a' => 'Zaras biggest sales: January Sale, June/July Sale, and Black Friday (November). The January and Summer sales offer the deepest discounts - typically 30-50% off. Zara does not do extreme discounts - sale prices are previous seasons items.'],
        ['q' => 'What is Zaras return policy?', 'a' => 'Zara return policy: 30 days for online orders. Items must be unworn with tags attached. Return by mail or in any Zara store. No receipt needed for store credit. For refund: Original payment method used. Returns are free - pre-paid label in package. Very customer-friendly!'],
        ['q' => 'Is Zara clothing good quality?', 'a' => 'Zara quality varies. Tips: Check fabric composition - natural fibers equal better quality. Read reviews for durability notes. Zara is known for trendy styles at accessible prices - not designer quality but stylish. Dry clean expensive items for longevity. Basic pieces last well.'],
        ['q' => 'Does Zara size run small?', 'a' => 'Zara often runs small compared to US sizing. Check size guide online before ordering. If between sizes, size up. Read reviews for sizing notes. European sizing tends to be smaller. Many recommend sizing up one for US wearers. Try in-store first - returns are free!']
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