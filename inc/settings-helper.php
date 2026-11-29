<?php
/**
 * توابع کمکی خواندن و مدیریت تنظیمات قالب هاشویچ
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

/**
 * دریافت مقادیر پیش‌فرض تمامی تنظیمات قالب
 *
 * @return array
 */
function hashvich_get_default_options() {
	return array(
		// ۱. عمومی و تماس
		'site_announcement_enabled' => false,
		'site_announcement_text'    => 'تحویل رایگان برای خریدهای بالای ۳۲۰ هزار تومان با کد ارسال رایگان!',
		'site_announcement_link'    => '',
		'phone_number'              => '02188774521',
		'phone_display'             => '۰۲۱ ۸۸۷۷ ۴۵۲۱',
		'support_phone'             => '09123456789',
		'contact_email'             => 'salam@hashvich.ir',
		'restaurant_address'        => 'تهران، خیابان ولیعصر، نبش کوچه بهار، پلاک ۲۱۸',
		'working_hours'             => 'دوشنبه تا پنج‌شنبه ۱۱:۰۰ تا ۲۳:۰۰',
		'social_instagram'          => 'https://instagram.com',
		'social_telegram'           => 'https://t.me/init10',
		'social_whatsapp'           => 'https://wa.me/989123456789',
		'header_orders_btn_text'    => 'سفارش‌های من',
		'footer_about_text'         => 'غذای سریع تازه در تهران؛ داغ در حدود ۳۰ دقیقه به دستتان می‌رسد یا آماده تحویل حضوری است.',
		'footer_copyright'          => 'تمامی حقوق محفوظ است.',
		'footer_newsletter_title'   => 'تخفیف‌ها در ایمیل شما',
		'footer_newsletter_desc'    => 'هفته‌ای یک ایمیل با غذاهای جدید و بهترین کدها. هر وقت خواستید لغو کنید.',

		// ۲. چیدمان صفحه اصلی و فعال‌سازی بخش‌ها
		'home_sections_order'       => array( 'hero', 'offers', 'picks', 'categories', 'deals', 'process', 'reviews' ),
		'section_hero_enabled'       => true,
		'section_offers_enabled'     => true,
		'section_picks_enabled'      => true,
		'section_categories_enabled' => true,
		'section_deals_enabled'      => true,
		'section_process_enabled'    => true,
		'section_reviews_enabled'    => true,

		// ۳. بخش هیرو (Hero)
		'hero_title_highlight'      => 'خوشمزه',
		'hero_title_main'           => "غذای سریع،\nتازه و داغ",
		'hero_description'          => 'ما آدم‌های گرسنه را به غذایی می‌رسانیم که ارزش انتظارش را دارد، بعد کاری می‌کنیم که این انتظار طولانی نشود. یک لقمه سریع می‌خواهید یا سفره‌ای پرپیمان؟ وعده بعدی‌تان از همین‌جا شروع می‌شود.',
		'hero_btn_text'             => 'همین حالا سفارش دهید',
		'hero_btn_url'              => home_url( '/menu/' ),
		'hero_quote_text'           => '“بهترین برگری بود که سال‌ها خورده‌ام. ارسالش هم واقعاً سریع بود.”',
		'hero_rating_num'           => '۴.۸',
		'hero_rating_label'         => 'بیش از ۱٬۵۰۰ مشتری خوشحال',
		'hero_burger_image'         => '',

		// ۴. بخش پیشنهادها و بنرها (Offers)
		// بنر ۱ (کاسه مرغ/سالاد)
		'offer_1_badge_num'         => '40',
		'offer_1_badge_prefix'      => 'تا',
		'offer_1_subtitle'          => 'غذاهایی که نمی‌شود رد کرد',
		'offer_1_title'             => 'تازه پخته، داغ سرو',
		'offer_1_btn_text'          => 'همین حالا سفارش دهید',
		'offer_1_btn_url'           => home_url( '/menu/' ),
		// بنر ۲ (پیتزا)
		'offer_2_badge_num'         => '50',
		'offer_2_badge_prefix'      => 'تا',
		'offer_2_subtitle'          => 'فوق خوشمزه',
		'offer_2_title'             => 'پیتزای تنوری دست‌ساز',
		'offer_2_pizza_spin'        => true,
		'offer_2_btn_text'          => 'همین حالا سفارش دهید',
		'offer_2_btn_url'           => home_url( '/menu/' ),
		// بنر ۳ (برگر بزرگ)
		'offer_3_badge_num'         => '30',
		'offer_3_badge_prefix'      => 'تا',
		'offer_3_title'             => 'برگرهای پر و پیمان',
		'offer_3_tag_1'             => 'فرصت محدود',
		'offer_3_tag_2'             => 'تخفیف ویژه',
		'offer_3_btn_text'          => 'همین حالا سفارش دهید',
		'offer_3_btn_url'           => home_url( '/menu/' ),

		// ۵. بخش انتخاب‌های ویژه (Picks)
		'picks_title'               => 'انتخاب‌های ویژه ما',
		'picks_subtitle'            => 'دیدن منوی کامل',
		'picks_subtitle_url'        => home_url( '/menu/' ),
		'picks_source'              => 'featured', // featured, latest, sale
		'picks_count'               => 6,

		// ۶. بخش دسته‌بندی‌ها (Categories)
		'categories_title'          => 'دسته‌به‌دسته، طعم‌های خوشمزه را کشف کنید',
		'categories_subtitle'       => 'هفت آشپزخانه زیر یک سقف. هر چه هوس کرده‌اید انتخاب کنید؛ داغ به درتان می‌رسانیم.',
		'categories_btn_text'       => 'دیدن همه دسته‌ها',
		'categories_btn_url'        => home_url( '/menu/' ),
		'categories_count'          => 6,

		// ۷. بخش تخفیف‌های لحظه‌ای (Deals)
		'deals_title'               => 'پیشنهادهای لحظه‌ای: به‌زودی تمام می‌شود!',
		'deals_subtitle'            => 'تخفیف‌های ویژه روزانه با تعداد محدود و زمان رو به پایان',
		'deals_timer_enabled'       => true,

		// ۸. فرآیند و شاخص‌ها (Process & Stats)
		'process_badge'             => 'سفارش آسان و سریع',
		'process_title'             => 'غذای داغ در سه قدم ساده',
		'process_description'       => 'بدون پیچیدگی و بدون نیاز به ثبت‌نام اجباری، تنها در چند دقیقه سفارش دهید و داغ تحویل بگیرید.',
		'step_1_title'              => 'غذای دلخواه را انتخاب کنید',
		'step_1_desc'               => 'منوی متنوع برگرها، پیتزاهای تنوری، سوخاری و سالادها را بررسی کرده و مخلفات را سفارشی‌سازی کنید.',
		'step_2_title'              => 'نشانی و زمان تحویل را وارد کنید',
		'step_2_desc'               => 'ارسال سریع با پیک موتوری ویژه حرارتی یا تحویل حضوری در نزدیک‌ترین شعبه را مشخص نمایید.',
		'step_3_title'              => 'داغ و تازه نوش جان کنید',
		'step_3_desc'               => 'سفارش در باکس‌های حرارتی پلمب‌شده نگه‌داری شده و حداکثر در ۲۸ دقیقه کاملاً گرم به دستتان می‌رسد.',
		'stat_1_label'              => 'میانگین زمان ارسال',
		'stat_1_value'              => '۲۸',
		'stat_1_unit'               => 'دقیقه',
		'stat_2_label'              => 'رضایت خریداران',
		'stat_2_value'              => '۴.۸',
		'stat_2_unit'               => '★',
		'stat_3_label'              => 'سفارش در هفته',
		'stat_3_value'              => '+۱٬۵۰۰',
		'stat_3_unit'               => '',
		'stat_4_label'              => 'شعب فعال تهران',
		'stat_4_value'              => '۷',
		'stat_4_unit'               => 'شعبه',

		// ۹. نظرات مشتریان (Reviews)
		'reviews_title'             => 'هفته‌ای محبوب بیش از ۱٬۵۰۰ نفر',
		'reviews_subtitle'          => 'میانگین ۴٫۸ از سفارش‌های تأییدشده',
		'reviews_btn_text'          => 'خواندن همه نظرات',
		'reviews_btn_url'           => home_url( '/reviews/' ),

		// ۱۰. تحویل و تسویه‌حساب (Delivery & Checkout)
		'store_status'              => 'open', // open, closed
		'store_closed_notice'       => 'رستوران در حال حاضر خارج از ساعات کاری است. سفارش شما در اولین بازه کاری بررسی خواهد شد.',
		'free_shipping_threshold'   => 320000,
		'flat_shipping_cost'        => 35000,
		'delivery_eta_text'         => '۲۵ تا ۳۵ دقیقه',
		'pickup_eta_text'           => 'آماده در ۱۲ تا ۱۸ دقیقه',
		'delivery_time_slots'       => "asap|در اسرع وقت (۲۵ تا ۳۵ دقیقه)\n18:00|امروز ساعت ۱۸:۰۰\n18:30|امروز ساعت ۱۸:۳۰\n19:00|امروز ساعت ۱۹:۰۰\n19:30|امروز ساعت ۱۹:۳۰\n20:00|امروز ساعت ۲۰:۰۰\n20:30|امروز ساعت ۲۰:۳۰\n21:00|امروز ساعت ۲۱:۰۰",
		'courier_tips'              => '0,20000,30000,50000',
		'checkout_guarantee_text'   => 'ضمانت بازگشت وجه در صورت عدم رضایت یا تاخیر',
	);
}

/**
 * دریافت یک تنظیم از تنظیمات قالب با قابلیت فال‌بک خودکار
 *
 * @param string $key کلید تنظیم
 * @param mixed  $default مقدار پیش‌فرض دلخواه اختیاری
 * @return mixed
 */
function hashvich_get_option( $key, $default = null ) {
	static $options = null;

	if ( null === $options ) {
		$options = get_option( 'hashvich_options', array() );
		if ( ! is_array( $options ) ) {
			$options = array();
		}
	}

	if ( array_key_exists( $key, $options ) && null !== $options[ $key ] && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}

	if ( null !== $default ) {
		return $default;
	}

	$defaults = hashvich_get_default_options();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : null;
}

/**
 * دریافت تمامی تنظیمات ترکیب‌شده با مقادیر پیش‌فرض
 *
 * @return array
 */
function hashvich_get_all_options() {
	$saved    = get_option( 'hashvich_options', array() );
	$defaults = hashvich_get_default_options();

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}
