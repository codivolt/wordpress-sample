<?php
/**
 * راه‌اندازی داده‌های نمونه فروشگاه بازار
 * اجرا: php tools/seed.php
 */

define( 'WP_INSTALLING', false );
require_once dirname( __DIR__ ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/* -------------------------------------------------------------------------
 * فعال‌سازی پلاگین و قالب
 * ---------------------------------------------------------------------- */

if ( ! is_plugin_active( 'bazaar-shop/bazaar-shop.php' ) ) {
	$result = activate_plugin( 'bazaar-shop/bazaar-shop.php' );
	if ( is_wp_error( $result ) ) {
		echo 'Plugin activation failed: ' . $result->get_error_message() . "\n";
		exit( 1 );
	}
	echo "پلاگین بازار شاپ فعال شد.\n";
}

if ( get_option( 'stylesheet' ) !== 'bazaar' ) {
	switch_theme( 'bazaar' );
	echo "قالب بازار فعال شد.\n";
}

bshop_create_pages();
bshop_default_settings();
flush_rewrite_rules();

if ( get_option( 'bshop_seeded' ) ) {
	echo "داده‌های نمونه قبلاً ایجاد شده است.\n";
	exit( 0 );
}

$root = dirname( __DIR__ ) . '/demo-assets/';

/* -------------------------------------------------------------------------
 * بارگذاری تصاویر
 * ---------------------------------------------------------------------- */

function bazaar_seed_image( $file, $title = '' ) {
	if ( ! file_exists( $file ) ) {
		echo "تصویر پیدا نشد: {$file}\n";
		return 0;
	}
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		echo 'خطا در بارگذاری تصویر: ' . $id->get_error_message() . "\n";
		return 0;
	}
	return $id;
}

$images = array();
foreach ( glob( $root . '*.jpg' ) as $file ) {
	$key             = basename( $file, '.jpg' );
	$images[ $key ]  = bazaar_seed_image( $file, $key );
}
echo 'تصاویر بارگذاری‌شده: ' . count( $images ) . "\n";

/* -------------------------------------------------------------------------
 * دسته‌بندی‌ها و برندها
 * ---------------------------------------------------------------------- */

$cats = array(
	'headphone' => array( 'هدفون و اسپیکر', 'هدفون، هندزفری و اسپیکرهای بلوتوثی با کیفیت صدای حرفه‌ای' ),
	'watch'     => array( 'ساعت هوشمند', 'ساعت‌های هوشمند و مچ‌بندهای ورزشی از برندهای معتبر' ),
	'mobile'    => array( 'موبایل و تبلت', 'گوشی‌های هوشمند با گارانتی رسمی و قیمت رقابتی' ),
	'laptop'    => array( 'لپ‌تاپ و کامپیوتر', 'لپ‌تاپ، مانیتور و لوازم جانبی کامپیوتر' ),
	'home'      => array( 'لوازم خانگی', 'لوازم آشپزخانه و خانه هوشمند' ),
	'accessory' => array( 'لوازم جانبی', 'کیبورد، ماوس، کیف و لوازم جانبی دیجیتال' ),
	'sport'     => array( 'ورزش و سفر', 'کفش، کوله و تجهیزات ورزشی و سفر' ),
);

$cat_ids = array();
foreach ( $cats as $slug => $data ) {
	$term = term_exists( $data[0], 'bshop_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $data[0], 'bshop_cat', array( 'slug' => $slug, 'description' => $data[1] ) );
	}
	$cat_ids[ $slug ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
}

$brands = array( 'سونی', 'اپل', 'سامسونگ', 'شیائومی', 'بوش', 'نایک', 'لاجیتک', 'فیلیپس' );
foreach ( $brands as $brand ) {
	if ( ! term_exists( $brand, 'bshop_brand' ) ) {
		wp_insert_term( $brand, 'bshop_brand' );
	}
}
echo "دسته‌بندی‌ها و برندها ساخته شد.\n";

/* -------------------------------------------------------------------------
 * محصولات
 * ---------------------------------------------------------------------- */

$products = array(
	array(
		'title'    => 'هدفون بی‌سیم حرفه‌ای سونی WH-1000XM5',
		'cat'      => 'headphone',
		'brand'    => 'سونی',
		'price'    => 18400000,
		'sale'     => 15290000,
		'stock'    => 12,
		'sku'      => 'SONY-XM5',
		'image'    => 'product-headphones',
		'featured' => 1,
		'badge'    => 'پرفروش',
		'excerpt'  => 'حذف نویز فعال نسل جدید، ۳۰ ساعت باتری و کیفیت صدای Hi-Res؛ انتخاب اول مسافران و عاشقان موسیقی.',
		'content'  => '<p>هدفون WH-1000XM5 با پردازنده اختصاصی V1 و هشت میکروفن، پیشرفته‌ترین فناوری حذف نویز سونی را ارائه می‌دهد. طراحی سبک‌تر، بالشتک‌های نرم‌تر و اتصال دو دستگاه به‌صورت هم‌زمان، تجربه استفاده روزمره را بسیار راحت‌تر کرده است.</p><p>با پشتیبانی از کدک LDAC و صدای Hi-Res، جزئیات موسیقی را همان‌طور که استودیو ضبط کرده می‌شنوید. شارژ سریع ۳ دقیقه‌ای، ۳ ساعت پخش موسیقی فراهم می‌کند.</p>',
		'specs'    => array(
			array( 'نوع اتصال', 'بلوتوث ۵.۲' ),
			array( 'مدت باتری', 'تا ۳۰ ساعت' ),
			array( 'حذف نویز', 'فعال (ANC)' ),
			array( 'وزن', '۲۵۰ گرم' ),
			array( 'گارانتی', '۱۸ ماه شرکتی' ),
		),
	),
	array(
		'title'    => 'ساعت هوشمند اپل واچ سری ۹ — ۴۵ میلی‌متری',
		'cat'      => 'watch',
		'brand'    => 'اپل',
		'price'    => 24500000,
		'sale'     => 21900000,
		'stock'    => 7,
		'sku'      => 'AW-S9-45',
		'image'    => 'product-watch',
		'featured' => 1,
		'excerpt'  => 'نمایشگر همیشه روشن، تراشه S9 و پایش پیشرفته سلامت؛ همراه روزهای ورزش و کار شما.',
		'content'  => '<p>اپل واچ سری ۹ با تراشه جدید S9 و نمایشگر روشن‌تر ۲۰۰۰ نیتی، تجربه‌ای روان‌تر از همیشه ارائه می‌دهد. قابلیت Double Tap امکان کنترل ساعت با یک حرکت انگشت را فراهم می‌کند.</p><p>پایش ضربان قلب، اکسیژن خون، خواب و تمرین‌های ورزشی متنوع، این ساعت را به یک دستیار سلامت کامل تبدیل کرده است.</p>',
		'specs'    => array(
			array( 'اندازه صفحه', '۱.۹ اینچ' ),
			array( 'باتری', 'تا ۱۸ ساعت' ),
			array( 'ضدآب', 'تا ۵۰ متر' ),
			array( 'سازگاری', 'iPhone' ),
			array( 'گارانتی', '۱۲ ماه' ),
		),
	),
	array(
		'title'    => 'گوشی موبایل سامسونگ گلکسی S24 — ۲۵۶ گیگابایت',
		'cat'      => 'mobile',
		'brand'    => 'سامسونگ',
		'price'    => 48900000,
		'sale'     => 0,
		'stock'    => 5,
		'sku'      => 'SM-S921',
		'image'    => 'product-phone',
		'featured' => 1,
		'excerpt'  => 'نمایشگر Dynamic AMOLED 120 هرتز، دوربین ۵۰ مگاپیکسلی و قابلیت‌های هوش مصنوعی گلکسی.',
		'content'  => '<p>گلکسی S24 با بدنه‌ای سبک و مقاوم، نمایشگر ۶.۲ اینچی و پردازنده Exynos 2400، یکی از کامل‌ترین گوشی‌های رده پرچم‌دار است. دوربین اصلی ۵۰ مگاپیکسل در نور کم نیز تصاویر شفاف ثبت می‌کند.</p><p>قابلیت‌های Galaxy AI مانند ترجمه هم‌زمان مکالمه و ویرایش هوشمند تصویر، تجربه کار با گوشی را متحول می‌کند.</p>',
		'specs'    => array(
			array( 'حافظه', '۲۵۶ گیگابایت' ),
			array( 'رم', '۸ گیگابایت' ),
			array( 'نمایشگر', '۶.۲ اینچ AMOLED 120Hz' ),
			array( 'دوربین اصلی', '۵۰ مگاپیکسل' ),
			array( 'باتری', '۴۰۰۰ میلی‌آمپر' ),
		),
	),
	array(
		'title'    => 'لپ‌تاپ ۱۴ اینچی اولترابوک — Core i7',
		'cat'      => 'laptop',
		'brand'    => 'اپل',
		'price'    => 76500000,
		'sale'     => 71900000,
		'stock'    => 3,
		'sku'      => 'ULTRA-14-i7',
		'image'    => 'product-laptop',
		'featured' => 1,
		'badge'    => 'جدید',
		'excerpt'  => 'بدنه آلومینیومی سبک، پردازنده نسل جدید، SSD یک ترابایتی و باتری ۱۴ ساعته برای کار حرفه‌ای.',
		'content'  => '<p>این اولترابوک ۱۴ اینچی با وزن ۱.۲ کیلوگرم، همراه ایده‌آل جلسات و سفرهای کاری است. نمایشگر IPS با پوشش ۱۰۰٪ sRGB برای طراحی و ویرایش عکس مناسب است.</p><p>پردازنده Core i7 نسل جدید همراه با ۱۶ گیگابایت رم و SSD پرسرعت، اجرای هم‌زمان چند برنامه سنگین را روان نگه می‌دارد.</p>',
		'specs'    => array(
			array( 'پردازنده', 'Core i7 نسل ۱۳' ),
			array( 'رم', '۱۶ گیگابایت' ),
			array( 'حافظه', 'SSD 1TB' ),
			array( 'نمایشگر', '۱۴ اینچ IPS' ),
			array( 'وزن', '۱.۲ کیلوگرم' ),
		),
	),
	array(
		'title'    => 'اسپیکر بلوتوثی قابل حمل شیائومی',
		'cat'      => 'headphone',
		'brand'    => 'شیائومی',
		'price'    => 3450000,
		'sale'     => 2790000,
		'stock'    => 24,
		'sku'      => 'MI-SPK-01',
		'image'    => 'product-speaker',
		'excerpt'  => 'صدای قوی ۲۰ واتی، ضدآب IPX7 و ۱۳ ساعت پخش مداوم؛ همراه سفر و طبیعت‌گردی.',
		'content'  => '<p>اسپیکر قابل حمل شیائومی با بدنه پارچه‌ای مقاوم و استاندارد ضدآب IPX7، در هر شرایطی همراه شماست. اتصال بلوتوث ۵.۳ پایدار و امکان اتصال دو اسپیکر برای صدای استریو از مزایای آن است.</p>',
		'specs'    => array(
			array( 'توان', '۲۰ وات' ),
			array( 'باتری', '۱۳ ساعت' ),
			array( 'ضدآب', 'IPX7' ),
			array( 'اتصال', 'بلوتوث ۵.۳' ),
		),
	),
	array(
		'title'    => 'اسپرسوساز خانگی بوش — ۱۵ بار',
		'cat'      => 'home',
		'brand'    => 'بوش',
		'price'    => 15800000,
		'sale'     => 13490000,
		'stock'    => 9,
		'sku'      => 'BOSCH-ESP',
		'image'    => 'product-coffee',
		'featured' => 1,
		'excerpt'  => 'قهوه‌ای حرفه‌ای در آشپزخانه خودتان؛ فشار ۱۵ بار، بخار شیر و طراحی استیل ضدزنگ.',
		'content'  => '<p>اسپرسوساز بوش با پمپ ۱۵ بار و سیستم گرمایش سریع، کرمای غلیظ و عطر واقعی قهوه را در خانه فراهم می‌کند. نازل بخار برای آماده‌سازی کاپوچینو و لاته مناسب است.</p><p>مخزن آب ۱.۵ لیتری و سینی قطره‌چکان جداشدنی، نگهداری دستگاه را ساده می‌کند.</p>',
		'specs'    => array(
			array( 'فشار', '۱۵ بار' ),
			array( 'توان', '۱۳۵۰ وات' ),
			array( 'مخزن آب', '۱.۵ لیتر' ),
			array( 'جنس بدنه', 'استیل ضدزنگ' ),
		),
	),
	array(
		'title'    => 'کفش ورزشی نایک ایر زوم — مردانه',
		'cat'      => 'sport',
		'brand'    => 'نایک',
		'price'    => 6900000,
		'sale'     => 0,
		'stock'    => 18,
		'sku'      => 'NIKE-AZ-42',
		'image'    => 'product-sneakers',
		'excerpt'  => 'سبک، خوش‌فرم و مناسب دویدن روزانه؛ زیره فوم واکنشی و رویه مش تنفسی.',
		'content'  => '<p>کفش ایر زوم با فوم واکنشی در پنجه، بازگشت انرژی مناسبی برای دویدن فراهم می‌کند. رویه مش تنفسی، پا را خنک نگه می‌دارد و کفی نرم برای استفاده طولانی روزانه طراحی شده است.</p>',
		'specs'    => array(
			array( 'جنسیت', 'مردانه' ),
			array( 'نوع', 'دویدن / روزمره' ),
			array( 'رویه', 'مش تنفسی' ),
			array( 'سایز موجود', '۴۰ تا ۴۵' ),
		),
	),
	array(
		'title'    => 'جاروبرقی شارژی ایستاده — ۲۵ کیلوپاسکال',
		'cat'      => 'home',
		'brand'    => 'فیلیپس',
		'price'    => 11200000,
		'sale'     => 9800000,
		'stock'    => 6,
		'sku'      => 'PH-VAC-25',
		'image'    => 'product-vacuum',
		'excerpt'  => 'مکش قوی ۲۵ کیلوپاسکال، فیلتر HEPA و باتری ۴۵ دقیقه‌ای؛ نظافت سریع خانه و ماشین.',
		'content'  => '<p>جاروبرقی شارژی ایستاده با موتور بدون جاروبک و مکش ۲۵ کیلوپاسکال، گرد و غبار و موی حیوانات خانگی را به‌راحتی جمع می‌کند. فیلتر HEPA قابل شست‌وشو، هوای خروجی را تصفیه می‌کند.</p>',
		'specs'    => array(
			array( 'مکش', '۲۵ کیلوپاسکال' ),
			array( 'باتری', '۴۵ دقیقه' ),
			array( 'فیلتر', 'HEPA' ),
			array( 'وزن', '۲.۴ کیلوگرم' ),
		),
	),
	array(
		'title'    => 'کیبورد مکانیکال ۷۵٪ با بک‌لایت آبی',
		'cat'      => 'accessory',
		'brand'    => 'لاجیتک',
		'price'    => 4200000,
		'sale'     => 3590000,
		'stock'    => 15,
		'sku'      => 'LOG-KB75',
		'image'    => 'product-keyboard',
		'badge'    => 'پیشنهاد ویژه',
		'excerpt'  => 'سوییچ‌های مکانیکال با لمس نرم، بدنه جمع‌وجمع و بک‌لایت آبی؛ مناسب کدنویسی و بازی.',
		'content'  => '<p>کیبورد مکانیکال ۷۵ درصد با طراحی فشرده، فضای میز را آزاد می‌کند. سوییچ‌های با روغن‌کاری کارخانه‌ای، صدای عمیق و لمس نرم دارند و بدنه آلومینیومی دوام بالایی ارائه می‌دهد.</p>',
		'specs'    => array(
			array( 'چیدمان', '۷۵ درصد' ),
			array( 'سوییچ', 'مکانیکال (Hot-swap)' ),
			array( 'اتصال', 'USB-C / بلوتوث' ),
			array( 'بک‌لایت', 'آبی' ),
		),
	),
	array(
		'title'    => 'کوله‌پشتی شهری ضدآب — ۲۵ لیتر',
		'cat'      => 'sport',
		'brand'    => 'نایک',
		'price'    => 2850000,
		'sale'     => 2290000,
		'stock'    => 22,
		'sku'      => 'BAG-URB-25',
		'image'    => 'product-backpack',
		'excerpt'  => 'جای لپ‌تاپ ۱۵ اینچی، پارچه ضدآب و طراحی مینیمال؛ همراه روزهای کاری و سفر.',
		'content'  => '<p>کوله شهری ۲۵ لیتری با جیب مخصوص لپ‌تاپ تا ۱۵ اینچ، پارچه ضدآب و بندهای ارگونومیک، گزینه‌ای مناسب برای رفت‌وآمد روزانه است. جیب مخفی پشتی برای وسایل ارزشمند طراحی شده است.</p>',
		'specs'    => array(
			array( 'حجم', '۲۵ لیتر' ),
			array( 'جای لپ‌تاپ', 'تا ۱۵ اینچ' ),
			array( 'جنس', 'پارچه ضدآب' ),
			array( 'رنگ', 'خاکستری' ),
		),
	),
);

$product_ids = array();

foreach ( $products as $p ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'bshop_product',
			'post_status'  => 'publish',
			'post_title'   => $p['title'],
			'post_content' => $p['content'],
			'post_excerpt' => $p['excerpt'],
			'post_author'  => 1,
		)
	);
	if ( is_wp_error( $id ) ) {
		continue;
	}

	wp_set_object_terms( $id, array( $cat_ids[ $p['cat'] ] ), 'bshop_cat' );
	wp_set_object_terms( $id, array( $p['brand'] ), 'bshop_brand' );

	update_post_meta( $id, '_price', $p['price'] );
	update_post_meta( $id, '_sale_price', $p['sale'] );
	update_post_meta( $id, '_stock', $p['stock'] );
	update_post_meta( $id, '_sku', $p['sku'] );
	update_post_meta( $id, '_min_qty', 1 );
	update_post_meta( $id, '_featured', ! empty( $p['featured'] ) ? '1' : '0' );
	update_post_meta( $id, '_badge', $p['badge'] ?? '' );
	update_post_meta( $id, '_specs', $p['specs'] );
	update_post_meta( $id, '_sales', wp_rand( 8, 90 ) );
	update_post_meta( $id, '_views', wp_rand( 200, 2400 ) );

	if ( ! empty( $images[ $p['image'] ] ) ) {
		set_post_thumbnail( $id, $images[ $p['image'] ] );
	}

	$product_ids[ $p['image'] ] = $id;
}
echo 'محصولات ساخته‌شده: ' . count( $product_ids ) . "\n";

/* -------------------------------------------------------------------------
 * دیدگاه‌ها و امتیاز
 * ---------------------------------------------------------------------- */

$reviews = array(
	array( 'کیفیت ساخت واقعاً بالاست. صدای بیس دقیق و حذف نویزش عالیه.', 'product-headphones', 5, 'رضا احمدی' ),
	array( 'بسته‌بندی سالم رسید، سریع‌تر از انتظار. ممنون از بازار.', 'product-headphones', 4, 'مینا صادقی' ),
	array( 'بعد از دو هفته استفاده، باتری‌اش واقعاً خوبه.', 'product-watch', 5, 'علی نوری' ),
	array( 'قیمت نسبت به امکانات منصفانه است.', 'product-phone', 4, 'حمید کاظمی' ),
	array( 'برای کارهای گرافیکی سبک عالیه و خیلی سبکه.', 'product-laptop', 5, 'شیما رستمی' ),
	array( 'قهوه‌اش عالی درمیاد، فقط تمیز کردنش کمی وقت می‌بره.', 'product-coffee', 4, 'پویا مرادی' ),
	array( 'کیفیت تایپ کردنش فوق‌العاده‌ست.', 'product-keyboard', 5, 'نیما فراهانی' ),
);
foreach ( $reviews as $r ) {
	if ( empty( $product_ids[ $r[1] ] ) ) {
		continue;
	}
	$comment_id = wp_insert_comment(
		array(
			'comment_post_ID'      => $product_ids[ $r[1] ],
			'comment_author'       => $r[3],
			'comment_author_email' => 'user@example.com',
			'comment_content'      => $r[0],
			'comment_approved'     => 1,
			'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( '-' . wp_rand( 1, 20 ) . ' days' ) ),
		)
	);
	if ( $comment_id ) {
		add_comment_meta( $comment_id, 'rating', $r[2] );
	}
}
echo "دیدگاه‌ها ثبت شد.\n";

/* -------------------------------------------------------------------------
 * کوپن‌ها
 * ---------------------------------------------------------------------- */

$coupons = array(
	array( 'BAZAAR10', 'percent', 10, 0, 100, '+60 days' ),
	array( 'WELCOME200', 'fixed', 200000, 1000000, 50, '+30 days' ),
	array( 'NOWRUZ15', 'percent', 15, 5000000, 0, '+90 days' ),
);
foreach ( $coupons as $c ) {
	if ( ! get_page_by_title( $c[0], OBJECT, 'bshop_coupon' ) ) {
		$cid = wp_insert_post(
			array(
				'post_type'   => 'bshop_coupon',
				'post_status' => 'publish',
				'post_title'  => $c[0],
			)
		);
		update_post_meta( $cid, '_type', $c[1] );
		update_post_meta( $cid, '_amount', $c[2] );
		update_post_meta( $cid, '_min_total', $c[3] );
		update_post_meta( $cid, '_limit', $c[4] );
		update_post_meta( $cid, '_used', 0 );
		update_post_meta( $cid, '_expiry', gmdate( 'Y-m-d', strtotime( $c[5] ) ) );
	}
}
echo "کوپن‌ها ساخته شد.\n";

/* -------------------------------------------------------------------------
 * سفارش‌های نمونه
 * ---------------------------------------------------------------------- */

$customers = array(
	array( 'سارا محمدی', '09121234567', 'تهران', 'خیابان ولیعصر، کوچه بهار، پلاک ۱۲', '1968432145' ),
	array( 'امیر رضایی', '09351112233', 'اصفهان', 'خیابان چهارباغ، ساختمان نگین، طبقه ۳', '8145689231' ),
	array( 'نگار کریمی', '09171234567', 'شیراز', 'بلوار زند، کوچه ۵، پلاک ۸', '7145689213' ),
	array( 'محمد حسینی', '09123334455', 'تهران', 'میدان صادقیه، بلوار فردوس، پلاک ۴۵', '1398765432' ),
	array( 'الهام موسوی', '09301234567', 'مشهد', 'بلوار وکیل‌آباد، پلاک ۱۰۲', '9134567891' ),
	array( 'کاوه شریفی', '09191112233', 'تبریز', 'خیابان امام، کوچه گلستان، پلاک ۷', '5156789234' ),
);

$statuses = array( 'completed', 'completed', 'completed', 'processing', 'shipped', 'pending', 'cancelled', 'refunded' );

for ( $i = 0; $i < 18; $i++ ) {
	$customer = $customers[ $i % count( $customers ) ];
	$status   = $statuses[ $i % count( $statuses ) ];
	$days_ago = wp_rand( 0, 29 );

	// انتخاب ۱ تا ۳ محصول تصادفی
	$pool    = array_values( $product_ids );
	shuffle( $pool );
	$picked  = array_slice( $pool, 0, wp_rand( 1, 3 ) );
	$items   = array();
	$subtotal = 0;
	foreach ( $picked as $pid ) {
		$qty   = wp_rand( 1, 2 );
		$price = bshop_price_of( $pid );
		$items[] = array(
			'product_id' => $pid,
			'title'      => get_the_title( $pid ),
			'price'      => $price,
			'qty'        => $qty,
			'subtotal'   => $price * $qty,
		);
		$subtotal += $price * $qty;
	}

	$shipping = $subtotal >= (float) bshop_setting( 'free_shipping_min', 0 ) ? 0 : (float) bshop_setting( 'shipping_cost', 0 );
	$tax      = round( $subtotal * (float) bshop_setting( 'tax_rate', 0 ) / 100 );
	$total    = $subtotal + $shipping + $tax;
	$method   = array( 'online', 'cod', 'bank' )[ $i % 3 ];

	$order_id = wp_insert_post(
		array(
			'post_type'   => 'bshop_order',
			'post_title'  => $customer[0],
			'post_status' => $status,
			'post_author' => 1,
			'post_date'   => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $days_ago . ' days ' . wp_rand( 9, 21 ) . ' hours' ) ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $days_ago . ' days ' . wp_rand( 9, 21 ) . ' hours' ) ),
			'meta_input'  => array(
				'_customer'       => array(
					'name'     => $customer[0],
					'phone'    => $customer[1],
					'email'    => 'customer' . $i . '@example.com',
					'province' => $customer[2],
					'city'     => $customer[2],
					'address'  => $customer[3],
					'postal'   => $customer[4],
				),
				'_items'          => $items,
				'_subtotal'       => $subtotal,
				'_discount'       => 0,
				'_shipping'       => $shipping,
				'_tax'            => $tax,
				'_total'          => $total,
				'_payment_method' => $method,
				'_order_key'      => wp_generate_password( 20, false ),
				'_note'           => '',
			),
		)
	);

	if ( is_wp_error( $order_id ) ) {
		continue;
	}

	if ( in_array( $status, array( 'completed', 'processing', 'shipped' ), true ) ) {
		update_post_meta(
			$order_id,
			'_payments',
			array(
				array(
					'amount' => $total,
					'method' => $method,
					'ref'    => 'TRX-' . wp_rand( 100000, 999999 ),
					'note'   => 'پرداخت موفق',
					'date'   => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $days_ago . ' days' ) ),
					'by'     => 1,
				),
			)
		);
	}

	if ( 'shipped' === $status ) {
		update_post_meta( $order_id, '_tracking_code', 'IR' . wp_rand( 100000000, 999999999 ) );
	}

	// کاهش موجودی واقعی برای گزارش‌های دقیق موجودی
	foreach ( $items as $item ) {
		$stock = bshop_stock( $item['product_id'] );
		if ( null !== $stock ) {
			update_post_meta( $item['product_id'], '_stock', max( 0, $stock - $item['qty'] ) );
		}
	}
}
echo "سفارش‌های نمونه ثبت شد.\n";

/* -------------------------------------------------------------------------
 * هزینه‌ها
 * ---------------------------------------------------------------------- */

$expenses = array(
	array( 'اجاره انبار — ماه جاری', 'اجاره', 18000000, '-5 days', 'مالک انبار' ),
	array( 'حقوق پرسنل بسته‌بندی', 'حقوق و دستمزد', 24000000, '-12 days', 'تیم عملیات' ),
	array( 'خرید موجودی هدفون', 'خرید کالا', 52000000, '-20 days', 'تأمین‌کننده اصلی' ),
	array( 'تبلیغات اینستاگرام', 'تبلیغات', 6500000, '-8 days', 'آژانس دیجیتال' ),
	array( 'بسته‌بندی و کارتن', 'بسته‌بندی', 3200000, '-3 days', 'چاپ و بسته' ),
	array( 'هزینه حمل و پیک', 'حمل و نقل', 4800000, '-1 days', 'پیک شهری' ),
);
foreach ( $expenses as $e ) {
	$eid = wp_insert_post(
		array(
			'post_type'   => 'bshop_expense',
			'post_status' => 'publish',
			'post_title'  => $e[0],
			'post_date'   => gmdate( 'Y-m-d H:i:s', strtotime( $e[3] ) ),
		)
	);
	update_post_meta( $eid, '_amount', $e[2] );
	update_post_meta( $eid, '_category', $e[1] );
	update_post_meta( $eid, '_date', gmdate( 'Y-m-d', strtotime( $e[3] ) ) );
	update_post_meta( $eid, '_vendor', $e[4] );
}
echo "هزینه‌ها ثبت شد.\n";

/* -------------------------------------------------------------------------
 * نوشته‌های مجله
 * ---------------------------------------------------------------------- */

$posts = array(
	array(
		'title'   => 'راهنمای کامل خرید هدفون بی‌سیم در ۱۴۰۴',
		'image'   => 'blog-1',
		'content' => '<p>انتخاب هدفون بی‌سیم فقط به قیمت خلاصه نمی‌شود. نوع کاربری، کیفیت درایور، میزان حذف نویز و عمر باتری چهار عاملی هستند که تجربه شما را تعیین می‌کنند.</p><h2>۱. نوع هدفون را مشخص کنید</h2><p>هدفون‌های روگوشی برای استفاده طولانی و کیفیت صدای بهتر مناسب‌ترند، در حالی که هدفون‌های درون‌گوشی سبک‌تر و قابل حمل‌تر هستند.</p><h2>۲. حذف نویز فعال (ANC)</h2><p>اگر در مترو یا محیط شلوغ کار می‌کنید، ANC یک ویژگی ضروری است. نسل جدید این فناوری تا ۹۰٪ صدای محیط را حذف می‌کند.</p><h2>۳. عمر باتری و شارژ سریع</h2><p>برای استفاده روزمره حداقل ۲۰ ساعت باتری توصیه می‌شود. شارژ سریع نیز در روزهای پرمشغله نجات‌بخش است.</p><p>در فروشگاه بازار می‌توانید هدفون‌ها را بر اساس قیمت، برند و امتیاز کاربران مقایسه کنید.</p>',
	),
	array(
		'title'   => 'ساعت هوشمند یا مچ‌بند؟ کدام برای شما مناسب است',
		'image'   => 'blog-2',
		'content' => '<p>اگر فقط قدم‌شمار و اعلان‌ها را می‌خواهید، یک مچ‌بند اقتصادی کافی است. اما اگر به پایش دقیق سلامت، GPS مستقل و پرداخت بی‌سیم نیاز دارید، ساعت هوشمند انتخاب درست است.</p><h2>پایش سلامت</h2><p>ساعت‌های هوشمند امروزی ضربان قلب، اکسیژن خون، کیفیت خواب و حتی نوار قلب را پایش می‌کنند.</p><h2>ورزش و تمرین</h2><p>وجود GPS داخلی برای دویدن و دوچرخه‌سواری تفاوت بزرگی ایجاد می‌کند؛ مچ‌بندها معمولاً به گوشی وابسته‌اند.</p><p>پیشنهاد ما: پیش از خرید، فهرست ویژگی‌هایی را که واقعاً استفاده می‌کنید بنویسید تا هزینه اضافه نکنید.</p>',
	),
	array(
		'title'   => '۷ نکته برای افزایش عمر لپ‌تاپ',
		'image'   => 'blog-3',
		'content' => '<p>لپ‌تاپ‌ها سرمایه‌ای چندساله هستند؛ با چند عادت ساده می‌توانید عمر مفید آن‌ها را چند سال افزایش دهید.</p><ol><li>همیشه از سطح صاف و تهویه مناسب استفاده کنید.</li><li>باتری را بین ۲۰ تا ۸۰ درصد نگه دارید.</li><li>گردش هوا و فن‌ها را هر شش ماه تمیز کنید.</li><li>از خاموش کردن کامل به‌جای sleep طولانی استفاده کنید.</li><li>آپدیت‌های امنیتی را عقب نیندازید.</li><li>برای جابه‌جایی از کیف مناسب استفاده کنید.</li><li>از نوسان برق محافظت کنید.</li></ol><p>رعایت این نکات ساده، هزینه تعمیرات را به‌شکل چشمگیری کاهش می‌دهد.</p>',
	),
);

foreach ( $posts as $post ) {
	$pid = wp_insert_post(
		array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_title'   => $post['title'],
			'post_content' => $post['content'],
			'post_excerpt' => bshop_excerpt( wp_strip_all_tags( $post['content'] ), 26 ),
			'post_author'  => 1,
		)
	);
	if ( ! empty( $images[ $post['image'] ] ) ) {
		set_post_thumbnail( $pid, $images[ $post['image'] ] );
	}
}
echo "نوشته‌های مجله ساخته شد.\n";

/* -------------------------------------------------------------------------
 * برگه‌های ثابت
 * ---------------------------------------------------------------------- */

function bazaar_seed_page( $title, $content, $slug = '' ) {
	$existing = get_page_by_path( $slug ? $slug : sanitize_title( $title ) );
	if ( $existing ) {
		return $existing->ID;
	}
	return wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug ? $slug : sanitize_title( $title ),
			'post_content' => $content,
			'post_author'  => 1,
		)
	);
}

$about_id = bazaar_seed_page(
	'درباره ما',
	'<p>«بازار» از سال ۱۳۹۸ با هدف ساده‌ای شروع شد: خرید کالای دیجیتال و لوازم خانگی باید مطمئن، سریع و بدون دردسر باشد.</p><h2>چه می‌کنیم؟</h2><p>ما محصولات را از تأمین‌کننده‌های رسمی تهیه می‌کنیم، پیش از ارسال بررسی می‌کنیم و با بسته‌بندی مناسب به دست شما می‌رسانیم. تیم پشتیبانی ما شنبه تا پنجشنبه از ۹ صبح تا ۹ شب پاسخگوی شماست.</p><h2>چرا بازار؟</h2><ul><li>ضمانت اصالت کالا و گارانتی معتبر</li><li>ارسال ۲۴ ساعته در تهران و ۲ تا ۳ روزه در شهرستان‌ها</li><li>۷ روز ضمانت بازگشت کالا</li><li>پیگیری آسان سفارش از حساب کاربری</li></ul><p>بیش از ۱۲٬۰۰۰ سفارش موفق، اعتماد شما به ماست.</p>',
	'about'
);

$contact_id = bazaar_seed_page(
	'تماس با ما',
	'<p>سؤالی دارید یا نیاز به راهنمایی برای انتخاب محصول؟ از راه‌های زیر با ما در تماس باشید.</p>[bshop_contact]',
	'contact'
);

$faq_id = bazaar_seed_page(
	'سؤالات متداول',
	'<h2>ارسال سفارش چقدر طول می‌کشد؟</h2><p>سفارش‌های تهران در ۲۴ ساعت کاری و شهرستان‌ها بین ۲ تا ۳ روز کاری ارسال می‌شوند.</p><h2>آیا امکان پرداخت در محل وجود دارد؟</h2><p>بله، برای شهر تهران و کرج امکان پرداخت هنگام تحویل فعال است.</p><h2>شرایط بازگشت کالا چیست؟</h2><p>تا ۷ روز پس از دریافت، در صورت سالم بودن بسته‌بندی و لوازم همراه، امکان بازگشت کالا وجود دارد.</p><h2>گارانتی محصولات چگونه است؟</h2><p>همه کالاها دارای گارانتی معتبر شرکتی هستند؛ مدت گارانتی در صفحه هر محصول ذکر شده است.</p><h2>چطور سفارشم را پیگیری کنم؟</h2><p>از بخش «حساب کاربری ← سفارش‌های من» شماره پیگیری و وضعیت سفارش را ببینید.</p>',
	'faq'
);

$terms_id = bazaar_seed_page(
	'قوانین و مقررات',
	'<p>استفاده از خدمات فروشگاه بازار به معنی پذیرش قوانین زیر است.</p><h2>ثبت سفارش</h2><p>ثبت سفارش پس از تکمیل اطلاعات ارسال و انتخاب روش پرداخت انجام می‌شود. قیمت‌ها به تومان و شامل مالیات بر ارزش افزوده است.</p><h2>پرداخت</h2><p>پرداخت آنلاین از طریق درگاه بانکی امن انجام می‌شود. در پرداخت کارت به کارت، سفارش پس از تأیید تراکنش پردازش می‌شود.</p><h2>حفظ حریم خصوصی</h2><p>اطلاعات شما فقط برای پردازش سفارش استفاده می‌شود و در اختیار شخص ثالث قرار نمی‌گیرد.</p>',
	'terms'
);

$home_id = bazaar_seed_page( 'خانه', '', 'home' );
$blog_id = bazaar_seed_page( 'مجله بازار', '', 'blog' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $blog_id );
echo "برگه‌ها ساخته شد.\n";

/* -------------------------------------------------------------------------
 * منوی اصلی
 * ---------------------------------------------------------------------- */

$menu_name = 'منوی بازار';
$menu      = wp_get_nav_menu_object( $menu_name );
if ( ! $menu ) {
	$menu_id = wp_create_nav_menu( $menu_name );

	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'خانه', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish' ) );
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'فروشگاه', 'menu-item-url' => bshop_url( 'shop' ), 'menu-item-status' => 'publish' ) );

	foreach ( array_slice( $cats, 0, 4, true ) as $slug => $data ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $data[0],
				'menu-item-object'    => 'bshop_cat',
				'menu-item-object-id' => $cat_ids[ $slug ],
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
			)
		);
	}

	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'مجله', 'menu-item-object' => 'page', 'menu-item-object-id' => $blog_id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'درباره ما', 'menu-item-object' => 'page', 'menu-item-object-id' => $about_id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'تماس با ما', 'menu-item-object' => 'page', 'menu-item-object-id' => $contact_id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	echo "منوی اصلی ساخته شد.\n";
}

/* -------------------------------------------------------------------------
 * پیکربندی نهایی
 * ---------------------------------------------------------------------- */

update_option( 'bshop_seeded', 1 );
update_option( 'default_comment_status', 'open' );
update_option( 'comment_registration', 0 );
flush_rewrite_rules();

echo "\n✅ راه‌اندازی کامل شد.\n";
echo 'محصولات: ' . wp_count_posts( 'bshop_product' )->publish . "\n";
echo 'سفارش‌ها: ' . wp_count_posts( 'bshop_order' )->publish . "\n";
echo 'آدرس سایت: http://127.0.0.1:8080\n';
