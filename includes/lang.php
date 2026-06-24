<?php
/**
 * Bloom Bazaar — Translation System
 * Supports: English (en), Arabic (ar), Kurdish Sorani (ku)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switch
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar', 'ku'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default language
$lang = $_SESSION['lang'] ?? 'en';

// Direction and font
$dir = ($lang === 'ar' || $lang === 'ku') ? 'rtl' : 'ltr';
$html_lang = $lang === 'ku' ? 'ckb' : $lang;

/**
 * All translations — natural, simple language
 */
$translations = [

    // ── Site ──
    'site_name' => [
        'en' => 'Bloom Bazaar',
        'ar' => 'سوق بلوم',
        'ku' => 'بازاڕی خونچە',
    ],
    'site_description' => [
        'en' => 'Your one-stop shop for beautiful flowers and unique bouquets',
        'ar' => 'وجهتك الأولى لأجمل الزهور والباقات الفريدة',
        'ku' => 'شوێنی یەکەمت بۆ جوانترین گوڵ و دەستەگوڵی تایبەت',
    ],

    // ── Navigation ──
    'nav_home' => [
        'en' => 'Home',
        'ar' => 'الرئيسية',
        'ku' => 'سەرەتا',
    ],
    'nav_shop' => [
        'en' => 'Shop',
        'ar' => 'المتجر',
        'ku' => 'فرۆشگا',
    ],
    'nav_contact' => [
        'en' => 'Contact',
        'ar' => 'تواصل معنا',
        'ku' => 'پەیوەندی',
    ],
    'nav_account' => [
        'en' => 'Account',
        'ar' => 'حسابي',
        'ku' => 'هەژمار',
    ],
    'nav_cart' => [
        'en' => 'Cart',
        'ar' => 'السلة',
        'ku' => 'سەبەتە',
    ],
    'nav_admin' => [
        'en' => 'Admin Dashboard',
        'ar' => 'لوحة التحكم',
        'ku' => 'داشبۆردی بەڕێوەبەر',
    ],

    // ── Theme ──
    'dark_mode' => [
        'en' => 'Dark Mode',
        'ar' => 'الوضع الداكن',
        'ku' => 'دۆخی تاریک',
    ],
    'light_mode' => [
        'en' => 'Light Mode',
        'ar' => 'الوضع الفاتح',
        'ku' => 'دۆخی ڕووناک',
    ],
    'language' => [
        'en' => 'Language',
        'ar' => 'اللغة',
        'ku' => 'زمان',
    ],

    // ── Home Page ──
    'hero_title' => [
        'en' => 'Welcome to Bloom Bazaar',
        'ar' => 'مرحباً بك في سوق بلوم',
        'ku' => 'بەخێربێیت بۆ بازاڕی خونچە',
    ],
    'hero_subtitle' => [
        'en' => 'Fresh Flowers, Unique Bouquets, and Express Delivery',
        'ar' => 'زهور طازجة، باقات فريدة، وتوصيل سريع',
        'ku' => 'گوڵی تازە، دەستەگوڵی تایبەت، و گەیاندنی خێرا',
    ],
    'shop_now' => [
        'en' => 'Shop Now',
        'ar' => 'تسوّق الآن',
        'ku' => 'ئێستا بکڕە',
    ],
    'best_sellers' => [
        'en' => 'Best Sellers',
        'ar' => 'الأكثر مبيعاً',
        'ku' => 'باشترین فرۆشراوەکان',
    ],
    'our' => [
        'en' => 'Our',
        'ar' => '',
        'ku' => '',
    ],
    'details' => [
        'en' => 'Details',
        'ar' => 'التفاصيل',
        'ku' => 'وردەکاری',
    ],
    'sold_units' => [
        'en' => 'Sold: %s units',
        'ar' => 'مباع: %s قطعة',
        'ku' => 'فرۆشراو: %s دانە',
    ],
    'testimonials_title' => [
        'en' => 'What Our Customers Say',
        'ar' => 'ماذا يقول عملاؤنا',
        'ku' => 'کڕیارەکانمان چی دەڵێن',
    ],
    'testimonial_1' => [
        'en' => 'The flowers were stunning! Delivered fresh and on time. Will order again!',
        'ar' => 'الزهور كانت رائعة! وصلت طازجة وفي الوقت المحدد. سأطلب مرة أخرى!',
        'ku' => 'گوڵەکان نایاب بوون! تازە و لە کاتی خۆیدا گەیشتن. دووبارە داواکاری دەکەم!',
    ],
    'testimonial_2' => [
        'en' => 'Amazing quality and great customer service. Highly recommend!',
        'ar' => 'جودة ممتازة وخدمة عملاء رائعة. أنصح بشدة!',
        'ku' => 'کوالیتی نایاب و خزمەتگوزاری باش. بە هێز پێشنیاری دەکەم!',
    ],
    'testimonial_3' => [
        'en' => 'Beautiful arrangements that made my special occasion even more memorable.',
        'ar' => 'تنسيقات جميلة جعلت مناسبتي الخاصة أكثر تميزاً.',
        'ku' => 'ڕازاندنەوەی جوان کە بۆنەی تایبەتەکەمی جوانتر کرد.',
    ],
    'about_us' => [
        'en' => 'About Us',
        'ar' => 'من نحن',
        'ku' => 'دەربارەی ئێمە',
    ],
    'about_text' => [
        'en' => 'At Bloom Bazaar, we are passionate about delivering the finest quality flowers and arrangements. With a wide selection of exotic and local varieties, we cater to every occasion. Whether you\'re celebrating a milestone or simply brightening your day, our flowers make the perfect choice.',
        'ar' => 'في سوق بلوم، نحن شغوفون بتقديم أجود أنواع الزهور والتنسيقات. مع مجموعة واسعة من الأنواع المحلية والنادرة، نلبي احتياجات كل مناسبة. سواء كنت تحتفل بإنجاز أو ترغب ببساطة في إضافة بهجة ليومك، زهورنا هي الخيار الأمثل.',
        'ku' => 'لە بازاڕی خونچەدا، ئێمە خولیای ئەوە هەیە باشترین جۆری گوڵ و ڕازاندنەوە پێشکەش بکەین. بە هەڵبژاردنی فراوان لە جۆرە نایابەکان و خۆماڵییەکان، پێداویستی هەر بۆنەیەک دابین دەکەین. جا ئەگەر شادییەک دەکەیت یان تەنها دەتەوێت ڕۆژت جوانتر بکەیت، گوڵەکانمان باشترین هەڵبژاردەن.',
    ],

    // ── Products Page ──
    'our_products' => [
        'en' => 'Our Products',
        'ar' => 'منتجاتنا',
        'ku' => 'بەرهەمەکانمان',
    ],
    'search_products' => [
        'en' => 'Search products...',
        'ar' => 'ابحث عن منتج...',
        'ku' => 'بگەڕێ بۆ بەرهەم...',
    ],
    'search' => [
        'en' => 'Search',
        'ar' => 'بحث',
        'ku' => 'گەڕان',
    ],
    'sort_by' => [
        'en' => 'Sort by',
        'ar' => 'ترتيب حسب',
        'ku' => 'ڕیزکردن بەپێی',
    ],
    'price_low_high' => [
        'en' => 'Price: Low to High',
        'ar' => 'السعر: من الأقل للأعلى',
        'ku' => 'نرخ: کەمەوە بۆ زۆر',
    ],
    'price_high_low' => [
        'en' => 'Price: High to Low',
        'ar' => 'السعر: من الأعلى للأقل',
        'ku' => 'نرخ: زۆرەوە بۆ کەم',
    ],
    'name_a_z' => [
        'en' => 'Name: A-Z',
        'ar' => 'الاسم: أ-ي',
        'ku' => 'ناو: ئا-یا',
    ],
    'name_z_a' => [
        'en' => 'Name: Z-A',
        'ar' => 'الاسم: ي-أ',
        'ku' => 'ناو: یا-ئا',
    ],
    'add_to_cart' => [
        'en' => 'Add to Cart',
        'ar' => 'أضف للسلة',
        'ku' => 'زیادبکە بۆ سەبەتە',
    ],
    'sale' => [
        'en' => 'Sale',
        'ar' => 'تخفيض',
        'ku' => 'داشکاندن',
    ],
    'new' => [
        'en' => 'New',
        'ar' => 'جديد',
        'ku' => 'نوێ',
    ],
    'no_products' => [
        'en' => 'No products found.',
        'ar' => 'لم يتم العثور على منتجات.',
        'ku' => 'هیچ بەرهەمێک نەدۆزرایەوە.',
    ],
    'product_added' => [
        'en' => 'Product added to cart successfully!',
        'ar' => 'تمت إضافة المنتج للسلة بنجاح!',
        'ku' => 'بەرهەمەکە بە سەرکەوتوویی زیادکرا بۆ سەبەتە!',
    ],
    'failed_add_cart' => [
        'en' => 'Failed to add product to cart.',
        'ar' => 'فشل في إضافة المنتج للسلة.',
        'ku' => 'زیادکردنی بەرهەم بۆ سەبەتە سەرکەوتوو نەبوو.',
    ],

    // ── Product Detail ──
    'related_products' => [
        'en' => 'Related Products',
        'ar' => 'منتجات ذات صلة',
        'ku' => 'بەرهەمە پەیوەندیدارەکان',
    ],

    // ── Cart / Checkout ──
    'checkout' => [
        'en' => 'Checkout',
        'ar' => 'إتمام الشراء',
        'ku' => 'تەواوکردنی کڕین',
    ],
    'cart_empty' => [
        'en' => 'Your cart is empty.',
        'ar' => 'سلتك فارغة.',
        'ku' => 'سەبەتەکەت بەتاڵە.',
    ],
    'go_back_products' => [
        'en' => 'Go back to products',
        'ar' => 'العودة إلى المنتجات',
        'ku' => 'بگەڕێوە بۆ بەرهەمەکان',
    ],
    'cart_items' => [
        'en' => 'Cart Items',
        'ar' => 'عناصر السلة',
        'ku' => 'بەرهەمەکانی سەبەتە',
    ],
    'product' => [
        'en' => 'Product',
        'ar' => 'المنتج',
        'ku' => 'بەرهەم',
    ],
    'price' => [
        'en' => 'Price',
        'ar' => 'السعر',
        'ku' => 'نرخ',
    ],
    'quantity' => [
        'en' => 'Quantity',
        'ar' => 'الكمية',
        'ku' => 'بڕ',
    ],
    'total' => [
        'en' => 'Total',
        'ar' => 'المجموع',
        'ku' => 'کۆی گشتی',
    ],
    'actions' => [
        'en' => 'Actions',
        'ar' => 'إجراءات',
        'ku' => 'کردارەکان',
    ],
    'remove' => [
        'en' => 'Remove',
        'ar' => 'حذف',
        'ku' => 'سڕینەوە',
    ],
    'please_login_checkout' => [
        'en' => 'Please login to proceed with the checkout.',
        'ar' => 'يرجى تسجيل الدخول لإتمام الشراء.',
        'ku' => 'تکایە بچۆ ژوورەوە بۆ تەواوکردنی کڕین.',
    ],
    'login' => [
        'en' => 'Login',
        'ar' => 'تسجيل الدخول',
        'ku' => 'چوونە ژوورەوە',
    ],
    'shipping_payment' => [
        'en' => 'Shipping & Payment Details',
        'ar' => 'تفاصيل الشحن والدفع',
        'ku' => 'وردەکاری ناردن و پارەدان',
    ],
    'full_name' => [
        'en' => 'Full Name',
        'ar' => 'الاسم الكامل',
        'ku' => 'ناوی تەواو',
    ],
    'shipping_address' => [
        'en' => 'Shipping Address',
        'ar' => 'عنوان الشحن',
        'ku' => 'ناونیشانی ناردن',
    ],
    'payment_method' => [
        'en' => 'Payment Method',
        'ar' => 'طريقة الدفع',
        'ku' => 'شێوازی پارەدان',
    ],
    'select_payment' => [
        'en' => 'Select Payment Method',
        'ar' => 'اختر طريقة الدفع',
        'ku' => 'شێوازی پارەدان هەڵبژێرە',
    ],
    'credit_card' => [
        'en' => 'Credit Card',
        'ar' => 'بطاقة ائتمان',
        'ku' => 'کارتی بانکی',
    ],
    'paypal' => [
        'en' => 'PayPal',
        'ar' => 'باي بال',
        'ku' => 'پەی پاڵ',
    ],
    'cash_on_delivery' => [
        'en' => 'Cash on Delivery',
        'ar' => 'الدفع عند الاستلام',
        'ku' => 'پارەدان لە کاتی وەرگرتن',
    ],
    'confirm_order' => [
        'en' => 'Confirm Order',
        'ar' => 'تأكيد الطلب',
        'ku' => 'داواکاری پشتڕاستبکەوە',
    ],

    // ── Payment Detail Fields ──
    'card_number' => [
        'en' => 'Card Number',
        'ar' => 'رقم البطاقة',
        'ku' => 'ژمارەی کارت',
    ],
    'cardholder_name' => [
        'en' => 'Cardholder Name',
        'ar' => 'اسم حامل البطاقة',
        'ku' => 'ناوی خاوەنی کارت',
    ],
    'expiry_date' => [
        'en' => 'Expiry Date',
        'ar' => 'تاريخ الانتهاء',
        'ku' => 'بەرواری بەسەرچوون',
    ],
    'cvv' => [
        'en' => 'CVV',
        'ar' => 'رمز الأمان',
        'ku' => 'ژمارەی پاراستن',
    ],
    'paypal_email' => [
        'en' => 'PayPal Email Address',
        'ar' => 'البريد الإلكتروني لباي بال',
        'ku' => 'ئیمەیڵی پەی پاڵ',
    ],
    'phone_number' => [
        'en' => 'Phone Number',
        'ar' => 'رقم الهاتف',
        'ku' => 'ژمارەی مۆبایل',
    ],
    'delivery_time' => [
        'en' => 'Preferred Delivery Time',
        'ar' => 'وقت التوصيل المفضل',
        'ku' => 'کاتی گەیاندنی دڵخواز',
    ],
    'morning' => [
        'en' => 'Morning (9AM - 12PM)',
        'ar' => 'صباحاً (9ص - 12م)',
        'ku' => 'بەیانی (9ب - 12ن)',
    ],
    'afternoon' => [
        'en' => 'Afternoon (12PM - 5PM)',
        'ar' => 'ظهراً (12م - 5م)',
        'ku' => 'نیوەڕۆ (12ن - 5ئ)',
    ],
    'evening' => [
        'en' => 'Evening (5PM - 9PM)',
        'ar' => 'مساءً (5م - 9م)',
        'ku' => 'ئێوارە (5ئ - 9ئ)',
    ],

    // ── Order Confirmation ──
    'order_confirmation' => [
        'en' => 'Order Confirmation',
        'ar' => 'تأكيد الطلب',
        'ku' => 'پشتڕاستکردنەوەی داواکاری',
    ],
    'thank_you_order' => [
        'en' => 'Thank you for your order,',
        'ar' => 'شكراً لطلبك،',
        'ku' => 'سوپاس بۆ داواکاریەکەت،',
    ],
    'order_details' => [
        'en' => 'Order Details',
        'ar' => 'تفاصيل الطلب',
        'ku' => 'وردەکاری داواکاری',
    ],
    'order_id' => [
        'en' => 'Order ID',
        'ar' => 'رقم الطلب',
        'ku' => 'ژمارەی داواکاری',
    ],
    'order_date' => [
        'en' => 'Order Date',
        'ar' => 'تاريخ الطلب',
        'ku' => 'بەرواری داواکاری',
    ],
    'status' => [
        'en' => 'Status',
        'ar' => 'الحالة',
        'ku' => 'بارودۆخ',
    ],
    'order_items' => [
        'en' => 'Order Items',
        'ar' => 'عناصر الطلب',
        'ku' => 'بەرهەمەکانی داواکاری',
    ],
    'grand_total' => [
        'en' => 'Grand Total',
        'ar' => 'المجموع الكلي',
        'ku' => 'کۆی گشتی',
    ],

    // ── Login / Register ──
    'sign_in' => [
        'en' => 'Sign In',
        'ar' => 'تسجيل الدخول',
        'ku' => 'چوونە ژوورەوە',
    ],
    'welcome_back' => [
        'en' => 'Welcome to a better experience',
        'ar' => 'مرحباً بك في تجربة أفضل',
        'ku' => 'بەخێربێیت بۆ ئەزموونێکی باشتر',
    ],
    'username' => [
        'en' => 'Username',
        'ar' => 'اسم المستخدم',
        'ku' => 'ناوی بەکارهێنەر',
    ],
    'password' => [
        'en' => 'Password',
        'ar' => 'كلمة المرور',
        'ku' => 'وشەی نهێنی',
    ],
    'enter_username' => [
        'en' => 'Enter your username',
        'ar' => 'أدخل اسم المستخدم',
        'ku' => 'ناوی بەکارهێنەر بنووسە',
    ],
    'enter_password' => [
        'en' => 'Enter your password',
        'ar' => 'أدخل كلمة المرور',
        'ku' => 'وشەی نهێنی بنووسە',
    ],
    'create_account' => [
        'en' => 'Create Account',
        'ar' => 'إنشاء حساب',
        'ku' => 'هەژمار دروستبکە',
    ],
    'email' => [
        'en' => 'Email',
        'ar' => 'البريد الإلكتروني',
        'ku' => 'ئیمەیڵ',
    ],
    'choose_username' => [
        'en' => 'Choose a username',
        'ar' => 'اختر اسم مستخدم',
        'ku' => 'ناوی بەکارهێنەرێک هەڵبژێرە',
    ],
    'email_placeholder' => [
        'en' => 'you@example.com',
        'ar' => 'you@example.com',
        'ku' => 'you@example.com',
    ],
    'create_strong_password' => [
        'en' => 'Create a strong password',
        'ar' => 'أنشئ كلمة مرور قوية',
        'ku' => 'وشەیەکی نهێنی بەهێز دروستبکە',
    ],
    'register' => [
        'en' => 'Register',
        'ar' => 'تسجيل',
        'ku' => 'تۆمارکردن',
    ],
    'invalid_credentials' => [
        'en' => 'Invalid username or password',
        'ar' => 'اسم المستخدم أو كلمة المرور غير صحيحة',
        'ku' => 'ناوی بەکارهێنەر یان وشەی نهێنی هەڵەیە',
    ],
    'username_exists' => [
        'en' => 'Username already exists.',
        'ar' => 'اسم المستخدم موجود مسبقاً.',
        'ku' => 'ئەم ناوی بەکارهێنەرە پێشتر بەکارهاتووە.',
    ],
    'account_created' => [
        'en' => 'Account created successfully! You can now log in.',
        'ar' => 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.',
        'ku' => 'هەژمارەکە بە سەرکەوتوویی دروستکرا! ئێستا دەتوانیت بچیتە ژوورەوە.',
    ],
    'account_failed' => [
        'en' => 'Failed to create account. Please try again.',
        'ar' => 'فشل في إنشاء الحساب. يرجى المحاولة مرة أخرى.',
        'ku' => 'دروستکردنی هەژمار سەرکەوتوو نەبوو. تکایە دووبارە هەوڵبدەوە.',
    ],

    // ── Account ──
    'my_account' => [
        'en' => 'My Account',
        'ar' => 'حسابي',
        'ku' => 'هەژمارەکەم',
    ],
    'welcome_user' => [
        'en' => 'Welcome,',
        'ar' => 'مرحباً،',
        'ku' => 'بەخێربێیت،',
    ],
    'role' => [
        'en' => 'Role',
        'ar' => 'الدور',
        'ku' => 'ڕۆڵ',
    ],
    'logout' => [
        'en' => 'Logout',
        'ar' => 'تسجيل الخروج',
        'ku' => 'چوونە دەرەوە',
    ],
    'my_orders' => [
        'en' => 'My Orders',
        'ar' => 'طلباتي',
        'ku' => 'داواکارییەکانم',
    ],
    'no_orders' => [
        'en' => 'You have no orders yet.',
        'ar' => 'ليس لديك طلبات بعد.',
        'ku' => 'هێشتا هیچ داواکارییەکت نییە.',
    ],
    'view' => [
        'en' => 'View',
        'ar' => 'عرض',
        'ku' => 'بینین',
    ],

    // ── Contact ──
    'contact_us' => [
        'en' => 'Contact Us',
        'ar' => 'تواصل معنا',
        'ku' => 'پەیوەندیمان پێوە بکە',
    ],
    'contact_subtitle' => [
        'en' => 'We\'d love to hear from you. Get in touch with us today!',
        'ar' => 'يسعدنا سماع رأيك. تواصل معنا اليوم!',
        'ku' => 'دڵخۆشین بە بیستینی قسەکانت. ئەمڕۆ پەیوەندیمان پێوە بکە!',
    ],
    'send_message' => [
        'en' => 'Send Us a Message',
        'ar' => 'أرسل لنا رسالة',
        'ku' => 'نامەیەکمان بۆ بنێرە',
    ],
    'your_name' => [
        'en' => 'Your Name',
        'ar' => 'اسمك',
        'ku' => 'ناوی تۆ',
    ],
    'your_email' => [
        'en' => 'Your Email',
        'ar' => 'بريدك الإلكتروني',
        'ku' => 'ئیمەیڵەکەت',
    ],
    'your_message' => [
        'en' => 'Your Message',
        'ar' => 'رسالتك',
        'ku' => 'نامەکەت',
    ],
    'enter_name' => [
        'en' => 'Enter your name',
        'ar' => 'أدخل اسمك',
        'ku' => 'ناوت بنووسە',
    ],
    'enter_email' => [
        'en' => 'Enter your email',
        'ar' => 'أدخل بريدك الإلكتروني',
        'ku' => 'ئیمەیڵەکەت بنووسە',
    ],
    'enter_message' => [
        'en' => 'Enter your message',
        'ar' => 'اكتب رسالتك',
        'ku' => 'نامەکەت بنووسە',
    ],
    'submit' => [
        'en' => 'Submit',
        'ar' => 'إرسال',
        'ku' => 'ناردن',
    ],
    'our_location' => [
        'en' => 'Our Location',
        'ar' => 'موقعنا',
        'ku' => 'شوێنمان',
    ],

    // ── Admin Dashboard ──
    'admin_dashboard' => [
        'en' => 'Admin Dashboard',
        'ar' => 'لوحة التحكم',
        'ku' => 'داشبۆردی بەڕێوەبەر',
    ],
    'manage_subtitle' => [
        'en' => 'Manage orders, users, and products',
        'ar' => 'إدارة الطلبات والمستخدمين والمنتجات',
        'ku' => 'بەڕێوەبردنی داواکاری، بەکارهێنەر، و بەرهەم',
    ],
    'statistics' => [
        'en' => 'Statistics',
        'ar' => 'الإحصائيات',
        'ku' => 'ئامارەکان',
    ],
    'orders' => [
        'en' => 'Orders',
        'ar' => 'الطلبات',
        'ku' => 'داواکارییەکان',
    ],
    'users' => [
        'en' => 'Users',
        'ar' => 'المستخدمون',
        'ku' => 'بەکارهێنەرەکان',
    ],
    'products' => [
        'en' => 'Products',
        'ar' => 'المنتجات',
        'ku' => 'بەرهەمەکان',
    ],
    'messages' => [
        'en' => 'Messages',
        'ar' => 'الرسائل',
        'ku' => 'نامەکان',
    ],
    'total_products' => [
        'en' => 'Total Products',
        'ar' => 'إجمالي المنتجات',
        'ku' => 'کۆی بەرهەمەکان',
    ],
    'total_users' => [
        'en' => 'Total Users',
        'ar' => 'إجمالي المستخدمين',
        'ku' => 'کۆی بەکارهێنەرەکان',
    ],
    'total_orders' => [
        'en' => 'Total Orders',
        'ar' => 'إجمالي الطلبات',
        'ku' => 'کۆی داواکارییەکان',
    ],
    'total_revenue' => [
        'en' => 'Total Revenue',
        'ar' => 'إجمالي الإيرادات',
        'ku' => 'کۆی داهات',
    ],
    'avg_order_value' => [
        'en' => 'Average Order Value',
        'ar' => 'متوسط قيمة الطلب',
        'ku' => 'نرخی ناوەندی داواکاری',
    ],
    'new_users_30' => [
        'en' => 'New Users (Last 30 Days)',
        'ar' => 'مستخدمون جدد (آخر 30 يوم)',
        'ku' => 'بەکارهێنەری نوێ (دوا 30 ڕۆژ)',
    ],
    'pending_orders' => [
        'en' => 'Pending Orders',
        'ar' => 'الطلبات المعلقة',
        'ku' => 'داواکارییە هەڵواسراوەکان',
    ],
    'out_of_stock' => [
        'en' => 'Products Out of Stock',
        'ar' => 'منتجات نفذت من المخزون',
        'ku' => 'بەرهەمە نەماوەکان',
    ],
    'all_orders' => [
        'en' => 'All Orders',
        'ar' => 'كل الطلبات',
        'ku' => 'هەموو داواکارییەکان',
    ],
    'no_orders_found' => [
        'en' => 'No orders found.',
        'ar' => 'لم يتم العثور على طلبات.',
        'ku' => 'هیچ داواکارییەک نەدۆزرایەوە.',
    ],
    'user_id' => [
        'en' => 'User ID',
        'ar' => 'رقم المستخدم',
        'ku' => 'ژمارەی بەکارهێنەر',
    ],
    'update' => [
        'en' => 'Update',
        'ar' => 'تحديث',
        'ku' => 'نوێکردنەوە',
    ],
    'users_list' => [
        'en' => 'Users List',
        'ar' => 'قائمة المستخدمين',
        'ku' => 'لیستی بەکارهێنەرەکان',
    ],
    'edit' => [
        'en' => 'Edit',
        'ar' => 'تعديل',
        'ku' => 'دەستکاری',
    ],
    'delete' => [
        'en' => 'Delete',
        'ar' => 'حذف',
        'ku' => 'سڕینەوە',
    ],
    'edit_user' => [
        'en' => 'Edit User',
        'ar' => 'تعديل المستخدم',
        'ku' => 'دەستکاری بەکارهێنەر',
    ],
    'save_changes' => [
        'en' => 'Save Changes',
        'ar' => 'حفظ التغييرات',
        'ku' => 'گۆڕانکارییەکان پاشەکەوتبکە',
    ],
    'confirm_delete_user' => [
        'en' => 'Are you sure you want to delete this user?',
        'ar' => 'هل أنت متأكد أنك تريد حذف هذا المستخدم؟',
        'ku' => 'دڵنیایت دەتەوێت ئەم بەکارهێنەرە بسڕیتەوە؟',
    ],
    'products_list' => [
        'en' => 'Products List',
        'ar' => 'قائمة المنتجات',
        'ku' => 'لیستی بەرهەمەکان',
    ],
    'add_new_product' => [
        'en' => 'Add New Product',
        'ar' => 'إضافة منتج جديد',
        'ku' => 'بەرهەمی نوێ زیادبکە',
    ],
    'product_name' => [
        'en' => 'Product Name',
        'ar' => 'اسم المنتج',
        'ku' => 'ناوی بەرهەم',
    ],
    'description' => [
        'en' => 'Description',
        'ar' => 'الوصف',
        'ku' => 'وەسف',
    ],
    'image_url' => [
        'en' => 'Image URL',
        'ar' => 'رابط الصورة',
        'ku' => 'لینکی وێنە',
    ],
    'image' => [
        'en' => 'Image',
        'ar' => 'الصورة',
        'ku' => 'وێنە',
    ],
    'image_file' => [
        'en' => 'Product Image File',
        'ar' => 'ملف صورة المنتج',
        'ku' => 'پەڕگەی وێنەی بەرهەم',
    ],
    'current_image' => [
        'en' => 'Current Image',
        'ar' => 'الصورة الحالية',
        'ku' => 'وێنەی ئێستا',
    ],
    'invalid_file_type' => [
        'en' => 'Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.',
        'ar' => 'نوع ملف غير صالح. يسمح فقط بصيغ JPG و JPEG و PNG و GIF و WEBP.',
        'ku' => 'جۆری پەڕگەی نەگونجاو. تەنها JPG، JPEG، PNG، GIF، و WEBP ڕێگەپێدراون.',
    ],
    'file_too_large' => [
        'en' => 'File is too large. Max size is 5MB.',
        'ar' => 'الملف كبير جداً. الحد الأقصى للحجم هو 5 ميجابايت.',
        'ku' => 'پەڕگەکە زۆر گەورەیە. زۆرترین قەبارە 5 مێگابایتە.',
    ],
    'upload_failed' => [
        'en' => 'Failed to upload image.',
        'ar' => 'فشل تحميل الصورة.',
        'ku' => 'بارکردنی وێنەکە سەرکەوتوو نەبوو.',
    ],
    'image_required' => [
        'en' => 'Product image is required.',
        'ar' => 'صورة المنتج مطلوبة.',
        'ku' => 'وێنەی بەرهەم پێویستە.',
    ],
    'image_info_edit' => [
        'en' => 'Leave empty to keep the current image. Max size: 5MB (JPG, JPEG, PNG, GIF, WEBP).',
        'ar' => 'اتركه فارغاً للاحتفاظ بالصورة الحالية. الحجم الأقصى: 5 ميجابايت (JPG، JPEG، PNG، GIF، WEBP).',
        'ku' => 'بەتاڵی بهێڵەرەوە بۆ هێشتنەوەی وێنەی ئێستا. زۆرترین قەبارە: 5 مێگابایت (JPG، JPEG، PNG، GIF، WEBP).',
    ],
    'image_info_add' => [
        'en' => 'Supported formats: JPG, JPEG, PNG, GIF, WEBP. Max size: 5MB. Defaults to placeholder if empty.',
        'ar' => 'الصيغ المدعومة: JPG، JPEG، PNG، GIF، WEBP. الحجم الأقصى: 5 ميجابايت. الافتراضي صورة مؤقتة إذا تركت فارغة.',
        'ku' => 'فۆرماتە پشتیوانیکراوەکان: JPG، JPEG، PNG، GIF، WEBP. زۆرترین قەبارە: 5 مێگابایت. وێنەی کاتی بەکاردێت ئەگەر بەتاڵ بێت.',
    ],
    'edit_product' => [
        'en' => 'Edit Product',
        'ar' => 'تعديل المنتج',
        'ku' => 'دەستکاری بەرهەم',
    ],
    'confirm_delete_product' => [
        'en' => 'Are you sure you want to delete this product?',
        'ar' => 'هل أنت متأكد أنك تريد حذف هذا المنتج؟',
        'ku' => 'دڵنیایت دەتەوێت ئەم بەرهەمە بسڕیتەوە؟',
    ],
    'contact_messages' => [
        'en' => 'Contact Messages',
        'ar' => 'رسائل التواصل',
        'ku' => 'نامەکانی پەیوەندی',
    ],
    'no_messages' => [
        'en' => 'No messages found.',
        'ar' => 'لم يتم العثور على رسائل.',
        'ku' => 'هیچ نامەیەک نەدۆزرایەوە.',
    ],
    'received_on' => [
        'en' => 'Received On',
        'ar' => 'تاريخ الاستلام',
        'ku' => 'لە بەرواری',
    ],
    'message' => [
        'en' => 'Message',
        'ar' => 'الرسالة',
        'ku' => 'نامە',
    ],
    'name' => [
        'en' => 'Name',
        'ar' => 'الاسم',
        'ku' => 'ناو',
    ],
    'id' => [
        'en' => 'ID',
        'ar' => 'الرقم',
        'ku' => 'ژمارە',
    ],

    // ── Order Statuses ──
    'pending' => [
        'en' => 'Pending',
        'ar' => 'قيد الانتظار',
        'ku' => 'چاوەڕوانە',
    ],
    'processing' => [
        'en' => 'Processing',
        'ar' => 'جاري المعالجة',
        'ku' => 'لە ئامادەکردندایە',
    ],
    'shipped' => [
        'en' => 'Shipped',
        'ar' => 'تم الشحن',
        'ku' => 'نێردرا',
    ],
    'completed' => [
        'en' => 'Completed',
        'ar' => 'مكتمل',
        'ku' => 'تەواوبوو',
    ],
    'cancelled' => [
        'en' => 'Cancelled',
        'ar' => 'ملغي',
        'ku' => 'هەڵوەشێنرایەوە',
    ],

    // ── Success / Error messages ──
    'order_status_updated' => [
        'en' => 'Order status updated successfully.',
        'ar' => 'تم تحديث حالة الطلب بنجاح.',
        'ku' => 'بارودۆخی داواکاری بە سەرکەوتوویی نوێکرایەوە.',
    ],
    'user_deleted' => [
        'en' => 'User deleted successfully.',
        'ar' => 'تم حذف المستخدم بنجاح.',
        'ku' => 'بەکارهێنەرەکە بە سەرکەوتوویی سڕایەوە.',
    ],
    'user_updated' => [
        'en' => 'User updated successfully.',
        'ar' => 'تم تحديث المستخدم بنجاح.',
        'ku' => 'بەکارهێنەرەکە بە سەرکەوتوویی نوێکرایەوە.',
    ],
    'product_deleted' => [
        'en' => 'Product deleted successfully.',
        'ar' => 'تم حذف المنتج بنجاح.',
        'ku' => 'بەرهەمەکە بە سەرکەوتوویی سڕایەوە.',
    ],
    'product_updated' => [
        'en' => 'Product updated successfully.',
        'ar' => 'تم تحديث المنتج بنجاح.',
        'ku' => 'بەرهەمەکە بە سەرکەوتوویی نوێکرایەوە.',
    ],
    'product_added' => [
        'en' => 'Product added successfully.',
        'ar' => 'تمت إضافة المنتج بنجاح.',
        'ku' => 'بەرهەمەکە بە سەرکەوتوویی زیادکرا.',
    ],
    'failed_update_order' => [
        'en' => 'Failed to update order status.',
        'ar' => 'فشل تحديث حالة الطلب.',
        'ku' => 'نوێکردنەوەی بارودۆخی داواکاری سەرکەوتوو نەبوو.',
    ],
    'failed_delete_user' => [
        'en' => 'Failed to delete user.',
        'ar' => 'فشل حذف المستخدم.',
        'ku' => 'سڕینەوەی بەکارهێنەر سەرکەوتوو نەبوو.',
    ],
    'failed_update_user' => [
        'en' => 'Failed to update user.',
        'ar' => 'فشل تحديث المستخدم.',
        'ku' => 'نوێکردنەوەی بەکارهێنەر سەرکەوتوو نەبوو.',
    ],
    'failed_delete_product' => [
        'en' => 'Failed to delete product.',
        'ar' => 'فشل حذف المنتج.',
        'ku' => 'سڕینەوەی بەرهەم سەرکەوتوو نەبوو.',
    ],
    'failed_update_product' => [
        'en' => 'Failed to update product.',
        'ar' => 'فشل تحديث المنتج.',
        'ku' => 'نوێکردنەوەی بەرهەم سەرکەوتوو نەبوو.',
    ],
    'failed_add_product' => [
        'en' => 'Failed to add product.',
        'ar' => 'فشل إضافة المنتج.',
        'ku' => 'زیادکردنی بەرهەم سەرکەوتوو نەبوو.',
    ],

    // ── Footer ──
    'footer_about' => [
        'en' => 'Bloom Bazaar is your trusted destination for premium flowers and bouquets. We deliver beauty to your doorstep.',
        'ar' => 'سوق بلوم هو وجهتك الموثوقة للزهور والباقات الفاخرة. نوصل الجمال إلى باب بيتك.',
        'ku' => 'بازاڕی خونچە شوێنی متمانەپێکراوی تۆیە بۆ گوڵ و دەستەگوڵی نایاب. جوانی دەگەیەنینە بەردەم دەرگای ماڵەکەت.',
    ],
    'quick_links' => [
        'en' => 'Quick Links',
        'ar' => 'روابط سريعة',
        'ku' => 'لینکە خێراکان',
    ],
    'contact_info' => [
        'en' => 'Contact Info',
        'ar' => 'معلومات التواصل',
        'ku' => 'زانیاری پەیوەندی',
    ],
    'newsletter' => [
        'en' => 'Newsletter',
        'ar' => 'النشرة البريدية',
        'ku' => 'هەواڵنامە',
    ],
    'newsletter_text' => [
        'en' => 'Subscribe to get updates on new arrivals and special offers.',
        'ar' => 'اشترك للحصول على آخر المستجدات والعروض الخاصة.',
        'ku' => 'بەشدار بە بۆ وەرگرتنی نوێترین هەواڵ و ئۆفەرە تایبەتەکان.',
    ],
    'subscribe' => [
        'en' => 'Subscribe',
        'ar' => 'اشتراك',
        'ku' => 'بەشداربوون',
    ],
    'all_rights' => [
        'en' => 'All rights reserved.',
        'ar' => 'جميع الحقوق محفوظة.',
        'ku' => 'هەموو مافەکان پارێزراون.',
    ],
    'close' => [
        'en' => 'Close',
        'ar' => 'إغلاق',
        'ku' => 'داخستن',
    ],
    'address_label' => [
        'en' => 'Sulaimani, Kurdistan Region, Iraq',
        'ar' => 'السليمانية، إقليم كردستان، العراق',
        'ku' => 'سلێمانی، هەرێمی کوردستان، عێراق',
    ],
    'profile_updated' => [
        'en' => 'Profile updated successfully!',
        'ar' => 'تم تحديث الملف الشخصي بنجاح!',
        'ku' => 'پرۆفایلەکە بە سەرکەوتوویی نوێکرایەوە!',
    ],
    'password_updated' => [
        'en' => 'Password updated successfully!',
        'ar' => 'تم تغيير كلمة المرور بنجاح!',
        'ku' => 'وشەی نهێنی بە سەرکەوتوویی نوێکرایەوە!',
    ],
    'current_password_invalid' => [
        'en' => 'Current password is incorrect.',
        'ar' => 'كلمة المرور الحالية غير صحيحة.',
        'ku' => 'وشەی نهێنی ئێستا هەڵەیە.',
    ],
    'passwords_dont_match' => [
        'en' => 'New passwords do not match.',
        'ar' => 'كلمات المرور الجديدة غير متطابقة.',
        'ku' => 'وشە نهێنییە نوێیەکان وەک یەک نین.',
    ],
    'update_profile' => [
        'en' => 'Update Profile',
        'ar' => 'تحديث الملف الشخصي',
        'ku' => 'نوێکردنەوەی پرۆفایل',
    ],
    'change_password' => [
        'en' => 'Change Password',
        'ar' => 'تغيير كلمة المرور',
        'ku' => 'گۆڕینی وشەی نهێنی',
    ],
    'current_password' => [
        'en' => 'Current Password',
        'ar' => 'كلمة المرور الحالية',
        'ku' => 'وشەی نهێنی ئێستا',
    ],
    'new_password' => [
        'en' => 'New Password',
        'ar' => 'كلمة المرور الجديدة',
        'ku' => 'وشەی نهێنی نوێ',
    ],
    'confirm_password' => [
        'en' => 'Confirm Password',
        'ar' => 'تأكيد كلمة المرور',
        'ku' => 'پشتڕاستکردنەوەی وشەی نهێنی',
    ],
    'phone' => [
        'en' => 'Phone Number',
        'ar' => 'رقم الهاتف',
        'ku' => 'ژمارەی مۆبایل',
    ],
    'address' => [
        'en' => 'Address',
        'ar' => 'العنوان',
        'ku' => 'ناونیشان',
    ],
    'save_profile' => [
        'en' => 'Save Profile',
        'ar' => 'حفظ الملف الشخصي',
        'ku' => 'پاشەکەوتکردنی پرۆفایل',
    ],
    'dashboard' => [
        'en' => 'Dashboard',
        'ar' => 'لوحة المعلومات',
        'ku' => 'داشبۆرد',
    ],
    'profile' => [
        'en' => 'Profile Settings',
        'ar' => 'إعدادات الملف الشخصي',
        'ku' => 'ڕێکخستنی پرۆفایل',
    ],
    'order_summary' => [
        'en' => 'Order Summary',
        'ar' => 'ملخص الطلب',
        'ku' => 'کورتەی داواکاری',
    ],
    'total_spent' => [
        'en' => 'Total Spent',
        'ar' => 'إجمالي الإنفاق',
        'ku' => 'کۆی خەرجکراو',
    ],
    'active_orders' => [
        'en' => 'Active Orders',
        'ar' => 'الطلبات النشطة',
        'ku' => 'داواکارییە چالاکەکان',
    ],
    'completed_orders' => [
        'en' => 'Completed Orders',
        'ar' => 'الطلبات المكتملة',
        'ku' => 'داواکارییە تەواوبووەکان',
    ],
    'security' => [
        'en' => 'Security',
        'ar' => 'الأمان',
        'ku' => 'پاراستن',
    ],
    'member_since' => [
        'en' => 'Member Since',
        'ar' => 'عضو منذ',
        'ku' => 'ئەندامە لە کاتی',
    ],
    'cannot_delete_self' => [
        'en' => 'You cannot delete your own account.',
        'ar' => 'لا يمكنك حذف حسابك الخاص.',
        'ku' => 'ناتوانیت هەژماری خۆت بسڕیتەوە.',
    ],
    'cannot_delete_last_admin' => [
        'en' => 'Cannot delete the last remaining administrator.',
        'ar' => 'لا يمكن حذف المسؤول الأخير المتبقي.',
        'ku' => 'ناتوانیت کۆتا بەڕێوەبەر بسڕیتەوە.',
    ],
];

/**
 * Get translated string
 */
function t($key) {
    global $translations, $lang;
    if (isset($translations[$key][$lang])) {
        return $translations[$key][$lang];
    }
    // Fallback to English
    if (isset($translations[$key]['en'])) {
        return $translations[$key]['en'];
    }
    return $key;
}

/**
 * Get current language direction
 */
function getDir() {
    global $dir;
    return $dir;
}

/**
 * Get current language code
 */
function getLang() {
    global $lang;
    return $lang;
}

/**
 * Get HTML lang attribute
 */
function getHtmlLang() {
    global $html_lang;
    return $html_lang;
}

/**
 * Build URL preserving current language
 */
function langUrl($url) {
    global $lang;
    $sep = (strpos($url, '?') !== false) ? '&' : '?';
    return $url . $sep . 'lang=' . $lang;
}
?>
