<?php
/**
 * پنل جامع تنظیمات اختصاصی قالب رستوران هاشویچ
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

/**
 * ثبت منوی اختصاصی تنظیمات قالب در پیشخوان وردپرس
 */
function hashvich_add_admin_menu() {
	// منوی سطح بالا
	add_menu_page(
		__( 'تنظیمات قالب هاشویچ', 'hashvich' ),
		__( 'تنظیمات هاشویچ', 'hashvich' ),
		'manage_options',
		'hashvich-settings',
		'hashvich_render_settings_page',
		'dashicons-food',
		59
	);

	// زیرمنو تحت پوسته (Appearance)
	add_theme_page(
		__( 'تنظیمات قالب هاشویچ', 'hashvich' ),
		__( 'تنظیمات هاشویچ', 'hashvich' ),
		'manage_options',
		'hashvich-settings',
		'hashvich_render_settings_page'
	);
}
add_action( 'admin_menu', 'hashvich_add_admin_menu' );

/**
 * بارگذاری استایل‌ها و اسکریپت‌های پنل تنظیمات
 *
 * @param string $hook هوک صفحه ادمین فعلی
 */
function hashvich_admin_settings_assets( $hook ) {
	if ( 'toplevel_page_hashvich-settings' !== $hook && 'appearance_page_hashvich-settings' !== $hook ) {
		return;
	}

	$theme_uri = get_template_directory_uri();
	$theme_dir = get_template_directory();

	// مدیا آپلودر وردپرس
	wp_enqueue_media();

	// فونت وزیرمتن
	$fonts_path = $theme_dir . '/assets/css/fonts.css';
	$fonts_ver  = file_exists( $fonts_path ) ? (string) filemtime( $fonts_path ) : HASHVICH_VERSION;
	wp_enqueue_style( 'hashvich-fonts', $theme_uri . '/assets/css/fonts.css', array(), $fonts_ver );

	// استایل ادمین
	$admin_css_path = $theme_dir . '/assets/css/admin.css';
	$admin_css_ver  = file_exists( $admin_css_path ) ? (string) filemtime( $admin_css_path ) : HASHVICH_VERSION;
	wp_enqueue_style( 'hashvich-admin-css', $theme_uri . '/assets/css/admin.css', array( 'hashvich-fonts' ), $admin_css_ver );

	// اسکریپت ادمین
	$admin_js_path = $theme_dir . '/assets/js/admin.js';
	$admin_js_ver  = file_exists( $admin_js_path ) ? (string) filemtime( $admin_js_path ) : HASHVICH_VERSION;
	wp_enqueue_script( 'hashvich-admin-js', $theme_uri . '/assets/js/admin.js', array( 'jquery' ), $admin_js_ver, true );
}
add_action( 'admin_enqueue_scripts', 'hashvich_admin_settings_assets' );

/**
 * ثبت تنظیمات در Settings API
 */
function hashvich_register_theme_settings() {
	register_setting(
		'hashvich_options_group',
		'hashvich_options',
		array(
			'sanitize_callback' => 'hashvich_sanitize_theme_options',
		)
	);
}
add_action( 'admin_init', 'hashvich_register_theme_settings' );

/**
 * تابع اعتبارسنجی و ایمن‌سازی مقادیر ورودی
 *
 * @param array $input مقادیر فرم
 * @return array مقادیر پاکسازی شده
 */
function hashvich_sanitize_theme_options( $input ) {
	if ( ! is_array( $input ) ) {
		return array();
	}

	$output   = array();
	$defaults = hashvich_get_default_options();

	// فیلدهای متنی ساده
	$text_fields = array(
		'phone_number', 'phone_display', 'support_phone', 'contact_email',
		'restaurant_address', 'working_hours', 'header_orders_btn_text',
		'footer_copyright', 'footer_newsletter_title',
		'hero_title_highlight', 'hero_btn_text', 'hero_rating_num', 'hero_rating_label',
		'offer_1_badge_num', 'offer_1_badge_prefix', 'offer_1_subtitle', 'offer_1_title', 'offer_1_btn_text',
		'offer_2_badge_num', 'offer_2_badge_prefix', 'offer_2_subtitle', 'offer_2_title', 'offer_2_btn_text',
		'offer_3_badge_num', 'offer_3_badge_prefix', 'offer_3_title', 'offer_3_tag_1', 'offer_3_tag_2', 'offer_3_btn_text',
		'picks_title', 'picks_subtitle', 'categories_title', 'categories_btn_text',
		'deals_title', 'deals_subtitle',
		'process_badge', 'process_title',
		'step_1_title', 'step_2_title', 'step_3_title',
		'stat_1_label', 'stat_1_value', 'stat_1_unit',
		'stat_2_label', 'stat_2_value', 'stat_2_unit',
		'stat_3_label', 'stat_3_value', 'stat_3_unit',
		'stat_4_label', 'stat_4_value', 'stat_4_unit',
		'reviews_title', 'reviews_subtitle', 'reviews_btn_text',
		'store_status', 'delivery_eta_text', 'pickup_eta_text', 'checkout_guarantee_text',
		'courier_tips', 'picks_source'
	);

	foreach ( $text_fields as $field ) {
		if ( isset( $input[ $field ] ) ) {
			$output[ $field ] = sanitize_text_field( $input[ $field ] );
		}
	}

	// فیلدهای متنی چندخطی / پاراگراف
	$textarea_fields = array(
		'site_announcement_text', 'footer_about_text', 'footer_newsletter_desc',
		'hero_title_main', 'hero_description', 'hero_quote_text',
		'categories_subtitle', 'process_description',
		'step_1_desc', 'step_2_desc', 'step_3_desc',
		'store_closed_notice', 'delivery_time_slots'
	);

	foreach ( $textarea_fields as $field ) {
		if ( isset( $input[ $field ] ) ) {
			$output[ $field ] = sanitize_textarea_field( $input[ $field ] );
		}
	}

	// فیلدهای آدرس URL
	$url_fields = array(
		'site_announcement_link', 'social_instagram', 'social_telegram', 'social_whatsapp',
		'hero_btn_url', 'hero_burger_image', 'offer_1_btn_url', 'offer_2_btn_url', 'offer_3_btn_url',
		'picks_subtitle_url', 'categories_btn_url', 'reviews_btn_url'
	);

	foreach ( $url_fields as $field ) {
		if ( isset( $input[ $field ] ) ) {
			$output[ $field ] = esc_url_raw( trim( $input[ $field ] ) );
		}
	}

	// فیلدهای عددی
	$numeric_fields = array(
		'free_shipping_threshold' => 320000,
		'flat_shipping_cost'      => 35000,
		'picks_count'             => 6,
		'categories_count'        => 6,
	);

	foreach ( $numeric_fields as $field => $def ) {
		if ( isset( $input[ $field ] ) ) {
			$output[ $field ] = absint( $input[ $field ] );
		} else {
			$output[ $field ] = $def;
		}
	}

	// فیلدهای بولین (سوئیچ روشن/خاموش)
	$boolean_fields = array(
		'site_announcement_enabled',
		'section_hero_enabled',
		'section_offers_enabled',
		'section_picks_enabled',
		'section_categories_enabled',
		'section_deals_enabled',
		'section_process_enabled',
		'section_reviews_enabled',
		'offer_2_pizza_spin',
		'deals_timer_enabled',
	);

	foreach ( $boolean_fields as $field ) {
		$output[ $field ] = ! empty( $input[ $field ] );
	}

	// ترتیب بخش‌های صفحه اصلی
	if ( isset( $input['home_sections_order'] ) && is_array( $input['home_sections_order'] ) ) {
		$allowed_sections = array( 'hero', 'offers', 'picks', 'categories', 'deals', 'process', 'reviews' );
		$valid_order      = array();
		foreach ( $input['home_sections_order'] as $sec ) {
			if ( in_array( $sec, $allowed_sections, true ) && ! in_array( $sec, $valid_order, true ) ) {
				$valid_order[] = $sec;
			}
		}
		// اضافه کردن موارد جامانده در صورت وجود
		foreach ( $allowed_sections as $sec ) {
			if ( ! in_array( $sec, $valid_order, true ) ) {
				$valid_order[] = $sec;
			}
		}
		$output['home_sections_order'] = $valid_order;
	} else {
		$output['home_sections_order'] = $defaults['home_sections_order'];
	}

	return $output;
}

/**
 * رندر صفحه تنظیمات قالب هاشویچ
 */
function hashvich_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$options  = hashvich_get_all_options();
	$img_uri  = get_template_directory_uri() . '/assets/images/';
	?>
	<div class="wrap hv-admin-wrap">
		<!-- هدر برندینگ هاشویچ -->
		<header class="hv-admin-header">
			<div class="hv-admin-brand">
				<svg viewBox="0 0 40 40" aria-hidden="true">
					<path d="M6 26c4 6 12 9 20 6" stroke="#f7c32e" stroke-width="3.4" fill="none" stroke-linecap="round"></path>
					<path d="M3 19c2 4 5 7 9 8.5" stroke="#f7c32e" stroke-width="3.4" fill="none" stroke-linecap="round" opacity=".55"></path>
					<path d="M17 5v9a4 4 0 0 0 3 3.8V33a2 2 0 0 0 4 0V17.8A4 4 0 0 0 27 14V5M22 5v8M33 5c-2.2 0-3.6 4.4-3.6 10 0 2 1 3.6 2.6 4V33a2 2 0 0 0 4 0V5z" stroke="#ffffff" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
				<div class="hv-admin-title">
					<h1><?php esc_html_e( 'تنظیمات جامع قالب هاشویچ', 'hashvich' ); ?></h1>
					<p><?php esc_html_e( 'مدیریت و شخصی‌سازی تمامی بخش‌های صفحه اصلی، بنرها، عناوین و تنظیمات فروشگاه', 'hashvich' ); ?></p>
				</div>
			</div>
			<div class="hv-admin-header-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="hv-btn-secondary">
					<span><?php esc_html_e( 'مشاهده وب‌سایت', 'hashvich' ); ?></span>
					<span class="dashicons dashicons-external" style="margin-top:2px;"></span>
				</a>
			</div>
		</header>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" id="hv-settings-form">
			<?php
			settings_fields( 'hashvich_options_group' );
			?>

			<div class="hv-admin-body">
				<!-- سایدبار زبانه‌ها -->
				<nav class="hv-tabs-nav" aria-label="<?php esc_attr_e( 'زبانه‌های تنظیمات', 'hashvich' ); ?>">
					<button type="button" class="hv-tab-link active" data-tab="general">
						<span class="hv-tab-icon">🏠</span>
						<span><?php esc_html_e( 'عمومی و اطلاعات تماس', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="layout">
						<span class="hv-tab-icon">📑</span>
						<span><?php esc_html_e( 'چیدمان صفحه اصلی', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="hero">
						<span class="hv-tab-icon">🦸</span>
						<span><?php esc_html_e( 'بخش هیرو (Hero)', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="offers">
						<span class="hv-tab-icon">🎁</span>
						<span><?php esc_html_e( 'پیشنهادها و بنرها', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="picks">
						<span class="hv-tab-icon">🍔</span>
						<span><?php esc_html_e( 'انتخاب‌های ویژه ما', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="categories">
						<span class="hv-tab-icon">🏷️</span>
						<span><?php esc_html_e( 'دسته‌بندی‌های منو', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="deals">
						<span class="hv-tab-icon">⚡</span>
						<span><?php esc_html_e( 'پیشنهادهای لحظه‌ای', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="process">
						<span class="hv-tab-icon">⚙️</span>
						<span><?php esc_html_e( 'فرآیند سفارش و آمار', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="reviews">
						<span class="hv-tab-icon">⭐</span>
						<span><?php esc_html_e( 'نظرات مشتریان', 'hashvich' ); ?></span>
					</button>
					<button type="button" class="hv-tab-link" data-tab="delivery">
						<span class="hv-tab-icon">🛵</span>
						<span><?php esc_html_e( 'ارسال و تسویه‌حساب', 'hashvich' ); ?></span>
					</button>
				</nav>

				<!-- محتوای زبانه‌ها -->
				<div class="hv-tabs-content">

					<!-- زبانه ۱: عمومی و اطلاعات تماس -->
					<div class="hv-tab-pane active" id="tab-general">
						<!-- کارت نوار اعلان بالا -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'نوار اعلان بالای سایت (Announcement Bar)', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'نمایش یک پیام تبلیغاتی یا فوری در بالاترین بخش هدر در تمامی صفحات سایت', 'hashvich' ); ?></p>

							<div class="hv-form-row">
								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[site_announcement_enabled]" value="1" <?php checked( $options['site_announcement_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( 'فعال‌سازی نوار اعلان', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'در صورت فعال بودن، در بالای هدر نمایش داده می‌شود.', 'hashvich' ); ?></span>
									</div>
								</div>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن اعلان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[site_announcement_text]" value="<?php echo esc_attr( $options['site_announcement_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک اعلان (اختیاری)', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[site_announcement_link]" value="<?php echo esc_url( $options['site_announcement_link'] ); ?>" placeholder="https://...">
								</div>
							</div>
						</div>

						<!-- کارت اطلاعات تماس و شعب -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'اطلاعات تماس و نشانی رستوران', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'این مشخصات در هدر، فوتر و صفحه تماس به طور خودکار نمایش داده می‌شوند.', 'hashvich' ); ?></p>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'شماره تماس اصلی (تلفن ثابت)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[phone_number]" value="<?php echo esc_attr( $options['phone_number'] ); ?>" dir="ltr">
									<span class="hv-desc"><?php esc_html_e( 'مثال: 02188774521 (جهت قابلیت کلیک و تماس تلفنی)', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن نمایشی شماره تماس', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[phone_display]" value="<?php echo esc_attr( $options['phone_display'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'مثال: ۰۲۱ ۸۸۷۷ ۴۵۲۱', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'موبایل / پشتیبانی فوری', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[support_phone]" value="<?php echo esc_attr( $options['support_phone'] ); ?>" dir="ltr">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'پست الکترونیک (ایمیل)', 'hashvich' ); ?></label>
									<input type="email" class="hv-input" name="hashvich_options[contact_email]" value="<?php echo esc_attr( $options['contact_email'] ); ?>" dir="ltr">
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'نشانی کامل شعبه مرکزی', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[restaurant_address]" value="<?php echo esc_attr( $options['restaurant_address'] ); ?>">
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'ساعات کاری رستوران', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[working_hours]" value="<?php echo esc_attr( $options['working_hours'] ); ?>">
								<span class="hv-desc"><?php esc_html_e( 'مثال: دوشنبه تا پنج‌شنبه ۱۱:۰۰ تا ۲۳:۰۰', 'hashvich' ); ?></span>
							</div>
						</div>

						<!-- کارت شبکه‌های اجتماعی -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'شبکه‌های اجتماعی', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'پیوندهای ارتباطی در فوتر و صفحه ارتباط با ما', 'hashvich' ); ?></p>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک اینستاگرام', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[social_instagram]" value="<?php echo esc_url( $options['social_instagram'] ); ?>" dir="ltr">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک کانال یا آیدی تلگرام', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[social_telegram]" value="<?php echo esc_url( $options['social_telegram'] ); ?>" dir="ltr">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک واتساپ', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[social_whatsapp]" value="<?php echo esc_url( $options['social_whatsapp'] ); ?>" dir="ltr">
								</div>
							</div>
						</div>

						<!-- کارت فوتر و هدر -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات هدر و فوتر', 'hashvich' ); ?></h3>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'متن دکمه هدر', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[header_orders_btn_text]" value="<?php echo esc_attr( $options['header_orders_btn_text'] ); ?>">
								<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: سفارش‌های من', 'hashvich' ); ?></span>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'متن معرفی کوتاه زیر نشان تجاری در فوتر', 'hashvich' ); ?></label>
								<textarea class="hv-textarea" name="hashvich_options[footer_about_text]"><?php echo esc_textarea( $options['footer_about_text'] ); ?></textarea>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان بخش خبرنامه فوتر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[footer_newsletter_title]" value="<?php echo esc_attr( $options['footer_newsletter_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن کپی‌رایت فوتر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[footer_copyright]" value="<?php echo esc_attr( $options['footer_copyright'] ); ?>">
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'توضیحات خبرنامه ایمیلی فوتر', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[footer_newsletter_desc]" value="<?php echo esc_attr( $options['footer_newsletter_desc'] ); ?>">
							</div>
						</div>
					</div>

					<!-- زبانه ۲: چیدمان و فعال‌سازی بخش‌های صفحه اصلی -->
					<div class="hv-tab-pane" id="tab-layout">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'مدیریت و فعال‌سازی بخش‌های صفحه اصلی', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'هر بخشی را که مایل به نمایش آن در صفحه اصلی نیستید می‌توانید به سادگی غیرفعال کنید.', 'hashvich' ); ?></p>

							<div class="hv-grid-2 hv-form-row">
								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_hero_enabled]" value="1" <?php checked( $options['section_hero_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۱. بخش هیرو (Hero Banner)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'عنوان اصلی و برگر شناور', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_offers_enabled]" value="1" <?php checked( $options['section_offers_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۲. بنرهای تخفیف و پیشنهادها (Offers)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'سه بنر تخفیف ۳۰٪، ۴۰٪ و ۵۰٪', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_picks_enabled]" value="1" <?php checked( $options['section_picks_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۳. انتخاب‌های ویژه ما (Picks)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'غذاهای برگزیده یا پرفروش', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_categories_enabled]" value="1" <?php checked( $options['section_categories_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۴. دسته‌بندی‌های منو (Categories)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'کارت‌های شناور دسته‌بندی با تصویر پیتزا', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_deals_enabled]" value="1" <?php checked( $options['section_deals_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۵. پیشنهادهای لحظه‌ای (Flash Deals)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'تخفیف‌های ویژه همراه با تایمر شمارش معکوس', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_process_enabled]" value="1" <?php checked( $options['section_process_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۶. فرآیند سفارش و آمار (Process)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'سه قدم سفارش تا تحویل و ۴ شاخص کلیدی', 'hashvich' ); ?></span>
									</div>
								</div>

								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[section_reviews_enabled]" value="1" <?php checked( $options['section_reviews_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( '۷. نظرات مشتریان (Reviews)', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'دیدگاه‌های خریداران تاییدشده', 'hashvich' ); ?></span>
									</div>
								</div>
							</div>
						</div>

						<!-- کارت ترتیب قرارگیری بخش‌ها -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'ترتیب چیدمان بخش‌های صفحه اصلی', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'با استفاده از دکمه‌های «بالا» و «پایین»، ترتیب نمایش بخش‌ها را مطابق سلیقه خود تغییر دهید.', 'hashvich' ); ?></p>

							<?php
							$sec_labels = array(
								'hero'       => __( 'بخش هیرو (Hero Banner)', 'hashvich' ),
								'offers'     => __( 'بنرهای پیشنهاد ویژه (Offers)', 'hashvich' ),
								'picks'      => __( 'انتخاب‌های ویژه ما (Picks)', 'hashvich' ),
								'categories' => __( 'دسته‌بندی‌های منو (Categories)', 'hashvich' ),
								'deals'      => __( 'پیشنهادهای لحظه‌ای (Flash Deals)', 'hashvich' ),
								'process'    => __( 'فرآیند سفارش و شاخص‌ها (Process)', 'hashvich' ),
								'reviews'    => __( 'نظرات مشتریان (Reviews)', 'hashvich' ),
							);
							$sections_order = isset( $options['home_sections_order'] ) && is_array( $options['home_sections_order'] ) ? $options['home_sections_order'] : array_keys( $sec_labels );
							?>
							<div class="hv-order-list" id="hv-sections-order-list">
								<?php
								$idx = 1;
								foreach ( $sections_order as $sec_key ) :
									if ( ! isset( $sec_labels[ $sec_key ] ) ) {
										continue;
									}
									?>
									<div class="hv-order-item" data-sec="<?php echo esc_attr( $sec_key ); ?>">
										<input type="hidden" name="hashvich_options[home_sections_order][]" value="<?php echo esc_attr( $sec_key ); ?>">
										<div class="hv-order-item-title">
											<span class="hv-order-index"><?php echo esc_html( $idx ); ?></span>
											<span><?php echo esc_html( $sec_labels[ $sec_key ] ); ?></span>
										</div>
										<div class="hv-order-actions">
											<button type="button" class="hv-btn-move hv-btn-up" title="<?php esc_attr_e( 'یک ردیف بالاتر', 'hashvich' ); ?>">▲ بالا</button>
											<button type="button" class="hv-btn-move hv-btn-down" title="<?php esc_attr_e( 'یک ردیف پایین‌تر', 'hashvich' ); ?>">▼ پایین</button>
										</div>
									</div>
									<?php
									$idx++;
								endforeach;
								?>
							</div>
						</div>
					</div>

					<!-- زبانه ۳: بخش هیرو -->
					<div class="hv-tab-pane" id="tab-hero">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات متون بخش هیرو (Hero)', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'کلمه رنگی اول عنوان (رنگ زرد)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[hero_title_highlight]" value="<?php echo esc_attr( $options['hero_title_highlight'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: خوشمزه', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'ادامه عنوان اصلی', 'hashvich' ); ?></label>
									<textarea class="hv-textarea" name="hashvich_options[hero_title_main]" style="min-height:50px;"><?php echo esc_textarea( $options['hero_title_main'] ); ?></textarea>
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: غذای سریع، تازه و داغ', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'پاراگراف توضیحی هیرو', 'hashvich' ); ?></label>
								<textarea class="hv-textarea" name="hashvich_options[hero_description]"><?php echo esc_textarea( $options['hero_description'] ); ?></textarea>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه سفارش هیرو (CTA)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[hero_btn_text]" value="<?php echo esc_attr( $options['hero_btn_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'آدرس لینک دکمه سفارش', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[hero_btn_url]" value="<?php echo esc_url( $options['hero_btn_url'] ); ?>" dir="ltr">
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'متن نقل‌قول رضایت مشتری در هیرو', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[hero_quote_text]" value="<?php echo esc_attr( $options['hero_quote_text'] ); ?>">
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عدد امتیاز مشتریان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[hero_rating_num]" value="<?php echo esc_attr( $options['hero_rating_num'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: ۴.۸', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن آمار مشتریان راضی', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[hero_rating_label]" value="<?php echo esc_attr( $options['hero_rating_label'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: بیش از ۱٬۵۰۰ مشتری خوشحال', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'تصویر چیزبرگر شاخص هیرو', 'hashvich' ); ?></label>
								<div style="display:flex; gap:10px; align-items:center;">
									<input type="text" class="hv-input" id="hero_burger_image" name="hashvich_options[hero_burger_image]" value="<?php echo esc_url( $options['hero_burger_image'] ); ?>" placeholder="<?php esc_attr_e( 'آدرس تصویر برگر یا انتخاب از کتابخانه رسانه', 'hashvich' ); ?>" dir="ltr">
									<button type="button" class="hv-btn-secondary hv-media-upload-btn" data-target="hero_burger_image"><?php esc_html_e( 'انتخاب از رسانه', 'hashvich' ); ?></button>
									<button type="button" class="hv-btn-secondary hv-media-remove-btn" data-target="hero_burger_image"><?php esc_html_e( 'حذف', 'hashvich' ); ?></button>
								</div>
								<?php
								$burger_src = ! empty( $options['hero_burger_image'] ) ? $options['hero_burger_image'] : $img_uri . 'photos/burger-stack.webp';
								?>
								<div style="margin-top:12px;">
									<img id="hero_burger_image_preview" src="<?php echo esc_url( $burger_src ); ?>" style="max-height:90px; border-radius:8px; border:1px solid #ddd; background:#f5f5f5; padding:4px;" alt="<?php esc_attr_e( 'پیش‌نمایش تصویر هیرو', 'hashvich' ); ?>">
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۴: پیشنهادها و بنرها -->
					<div class="hv-tab-pane" id="tab-offers">
						<!-- بنر ۱: کاسه مرغ ترد -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'بنر شماره ۱ (کاسه مرغ و سالاد — زرد ملایم)', 'hashvich' ); ?></h3>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'درصد تخفیف (عدد انگلیسی)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_1_badge_num]" value="<?php echo esc_attr( $options['offer_1_badge_num'] ); ?>" dir="ltr">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 40 (درصد)', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'پیشوند بج تخفیف', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_1_badge_prefix]" value="<?php echo esc_attr( $options['offer_1_badge_prefix'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: تا', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان کوچک بالای بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_1_subtitle]" value="<?php echo esc_attr( $options['offer_1_subtitle'] ); ?>">
								</div>
							</div>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان اصلی بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_1_title]" value="<?php echo esc_attr( $options['offer_1_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_1_btn_text]" value="<?php echo esc_attr( $options['offer_1_btn_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک دکمه بنر', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[offer_1_btn_url]" value="<?php echo esc_url( $options['offer_1_btn_url'] ); ?>" dir="ltr">
								</div>
							</div>
						</div>

						<!-- بنر ۲: پیتزا تنوری -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'بنر شماره ۲ (پیتزا تنوری دست‌ساز — سبز جنگلی)', 'hashvich' ); ?></h3>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'درصد تخفیف (عدد انگلیسی)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_2_badge_num]" value="<?php echo esc_attr( $options['offer_2_badge_num'] ); ?>" dir="ltr">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 50 (درصد)', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'پیشوند بج تخفیف', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_2_badge_prefix]" value="<?php echo esc_attr( $options['offer_2_badge_prefix'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان کوچک بالای بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_2_subtitle]" value="<?php echo esc_attr( $options['offer_2_subtitle'] ); ?>">
								</div>
							</div>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان اصلی بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_2_title]" value="<?php echo esc_attr( $options['offer_2_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_2_btn_text]" value="<?php echo esc_attr( $options['offer_2_btn_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'لینک دکمه بنر', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[offer_2_btn_url]" value="<?php echo esc_url( $options['offer_2_btn_url'] ); ?>" dir="ltr">
								</div>
							</div>

							<div class="hv-form-row">
								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[offer_2_pizza_spin]" value="1" <?php checked( $options['offer_2_pizza_spin'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( 'انیمیشن چرخش پیتزا', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'پیتزا با چرخش آرام ۳۶۰ درجه نمایش داده شود.', 'hashvich' ); ?></span>
									</div>
								</div>
							</div>
						</div>

						<!-- بنر ۳: برگر بزرگ -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'بنر شماره ۳ (برگرهای پر و پیمان — گوجه‌ای بزرگ)', 'hashvich' ); ?></h3>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'درصد تخفیف بج ستاره‌ای (عدد انگلیسی)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_badge_num]" value="<?php echo esc_attr( $options['offer_3_badge_num'] ); ?>" dir="ltr">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 30 (درصد)', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'پیشوند بج تخفیف', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_badge_prefix]" value="<?php echo esc_attr( $options['offer_3_badge_prefix'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان بنر برگر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_title]" value="<?php echo esc_attr( $options['offer_3_title'] ); ?>">
								</div>
							</div>

							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'بج برچسب اول', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_tag_1]" value="<?php echo esc_attr( $options['offer_3_tag_1'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: فرصت محدود', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'بج برچسب دوم', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_tag_2]" value="<?php echo esc_attr( $options['offer_3_tag_2'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: تخفیف ویژه', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه بنر', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[offer_3_btn_text]" value="<?php echo esc_attr( $options['offer_3_btn_text'] ); ?>">
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۵: انتخاب‌های ویژه ما -->
					<div class="hv-tab-pane" id="tab-picks">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات بخش انتخاب‌های ویژه ما (Picks)', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان بخش', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[picks_title]" value="<?php echo esc_attr( $options['picks_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن لینک بالای بخش', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[picks_subtitle]" value="<?php echo esc_attr( $options['picks_subtitle'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: دیدن منوی کامل', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'منبع انتخاب محصولات ووکامرس', 'hashvich' ); ?></label>
									<select class="hv-select" name="hashvich_options[picks_source]">
										<option value="featured" <?php selected( $options['picks_source'], 'featured' ); ?>><?php esc_html_e( 'محصولات ویژه (Featured Products)', 'hashvich' ); ?></option>
										<option value="latest" <?php selected( $options['picks_source'], 'latest' ); ?>><?php esc_html_e( 'جدیدترین محصولات منتشرشده', 'hashvich' ); ?></option>
										<option value="sale" <?php selected( $options['picks_source'], 'sale' ); ?>><?php esc_html_e( 'محصولات دارای تخفیف و حراج (On Sale)', 'hashvich' ); ?></option>
									</select>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'تعداد غذاهای نمایشی', 'hashvich' ); ?></label>
									<input type="number" min="3" max="18" step="3" class="hv-input" name="hashvich_options[picks_count]" value="<?php echo esc_attr( $options['picks_count'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'توصیه می‌شود مضربی از ۳ باشد (۳، ۶، ۹ یا ۱۲)', 'hashvich' ); ?></span>
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۶: دسته‌بندی‌های منو -->
					<div class="hv-tab-pane" id="tab-categories">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات بخش دسته‌بندی‌ها (Categories Showcase)', 'hashvich' ); ?></h3>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'عنوان بخش دسته‌بندی‌ها', 'hashvich' ); ?></label>
								<input type="text" class="hv-input" name="hashvich_options[categories_title]" value="<?php echo esc_attr( $options['categories_title'] ); ?>">
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'توضیحات کوتاه زیر عنوان', 'hashvich' ); ?></label>
								<textarea class="hv-textarea" name="hashvich_options[categories_subtitle]"><?php echo esc_textarea( $options['categories_subtitle'] ); ?></textarea>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه مشاهده همه دسته‌ها', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[categories_btn_text]" value="<?php echo esc_attr( $options['categories_btn_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'تعداد دسته‌های نمایشی در صفحه اصلی', 'hashvich' ); ?></label>
									<input type="number" min="4" max="12" class="hv-input" name="hashvich_options[categories_count]" value="<?php echo esc_attr( $options['categories_count'] ); ?>">
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۷: پیشنهادهای لحظه‌ای -->
					<div class="hv-tab-pane" id="tab-deals">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات بخش پیشنهادهای لحظه‌ای (Flash Deals)', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان بخش', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[deals_title]" value="<?php echo esc_attr( $options['deals_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'توضیحات زیر عنوان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[deals_subtitle]" value="<?php echo esc_attr( $options['deals_subtitle'] ); ?>">
								</div>
							</div>

							<div class="hv-form-row">
								<div class="hv-switch-wrap">
									<label class="hv-switch">
										<input type="checkbox" name="hashvich_options[deals_timer_enabled]" value="1" <?php checked( $options['deals_timer_enabled'] ); ?>>
										<span class="hv-slider"></span>
									</label>
									<div class="hv-switch-info">
										<strong><?php esc_html_e( 'نمایش تایمر شمارش معکوس تخفیف', 'hashvich' ); ?></strong>
										<span><?php esc_html_e( 'نمایش چیپ انیمیشنی زمان باقی‌مانده زیر هر غذا', 'hashvich' ); ?></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۸: فرآیند و شاخص‌ها -->
					<div class="hv-tab-pane" id="tab-process">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'سرتیتر و مراحل سه‌گانه سفارش', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'بج کوچک بالای عنوان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[process_badge]" value="<?php echo esc_attr( $options['process_badge'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان اصلی بخش', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[process_title]" value="<?php echo esc_attr( $options['process_title'] ); ?>">
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'توضیحات بخش', 'hashvich' ); ?></label>
								<textarea class="hv-textarea" name="hashvich_options[process_description]"><?php echo esc_textarea( $options['process_description'] ); ?></textarea>
							</div>

							<!-- قدم‌های سه‌گانه -->
							<h4 style="margin:20px 0 10px; font-weight:700; color:#104a2f;"><?php esc_html_e( 'مراحل سه‌گانه سفارش', 'hashvich' ); ?></h4>
							<div class="hv-grid-3 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'قدم ۱ — عنوان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[step_1_title]" value="<?php echo esc_attr( $options['step_1_title'] ); ?>">
									<label class="hv-label" style="margin-top:8px;"><?php esc_html_e( 'قدم ۱ — توضیحات', 'hashvich' ); ?></label>
									<textarea class="hv-textarea" style="min-height:70px;" name="hashvich_options[step_1_desc]"><?php echo esc_textarea( $options['step_1_desc'] ); ?></textarea>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'قدم ۲ — عنوان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[step_2_title]" value="<?php echo esc_attr( $options['step_2_title'] ); ?>">
									<label class="hv-label" style="margin-top:8px;"><?php esc_html_e( 'قدم ۲ — توضیحات', 'hashvich' ); ?></label>
									<textarea class="hv-textarea" style="min-height:70px;" name="hashvich_options[step_2_desc]"><?php echo esc_textarea( $options['step_2_desc'] ); ?></textarea>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'قدم ۳ — عنوان', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[step_3_title]" value="<?php echo esc_attr( $options['step_3_title'] ); ?>">
									<label class="hv-label" style="margin-top:8px;"><?php esc_html_e( 'قدم ۳ — توضیحات', 'hashvich' ); ?></label>
									<textarea class="hv-textarea" style="min-height:70px;" name="hashvich_options[step_3_desc]"><?php echo esc_textarea( $options['step_3_desc'] ); ?></textarea>
								</div>
							</div>
						</div>

						<!-- شاخص‌های کلیدی (Stats 4-card) -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'چهار شاخص و آمار کلیدی رستوران', 'hashvich' ); ?></h3>

							<div class="hv-grid-4 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'شاخص ۱ (زمان ارسال)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[stat_1_label]" value="<?php echo esc_attr( $options['stat_1_label'] ); ?>" placeholder="عنوان">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_1_value]" value="<?php echo esc_attr( $options['stat_1_value'] ); ?>" placeholder="مقدار عددی">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_1_unit]" value="<?php echo esc_attr( $options['stat_1_unit'] ); ?>" placeholder="واحد (دقیقه)">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'شاخص ۲ (رضایت)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[stat_2_label]" value="<?php echo esc_attr( $options['stat_2_label'] ); ?>" placeholder="عنوان">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_2_value]" value="<?php echo esc_attr( $options['stat_2_value'] ); ?>" placeholder="مقدار عددی">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_2_unit]" value="<?php echo esc_attr( $options['stat_2_unit'] ); ?>" placeholder="واحد (★)">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'شاخص ۳ (سفارش هفتگی)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[stat_3_label]" value="<?php echo esc_attr( $options['stat_3_label'] ); ?>" placeholder="عنوان">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_3_value]" value="<?php echo esc_attr( $options['stat_3_value'] ); ?>" placeholder="مقدار عددی">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_3_unit]" value="<?php echo esc_attr( $options['stat_3_unit'] ); ?>" placeholder="واحد">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'شاخص ۴ (شعب فعال)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[stat_4_label]" value="<?php echo esc_attr( $options['stat_4_label'] ); ?>" placeholder="عنوان">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_4_value]" value="<?php echo esc_attr( $options['stat_4_value'] ); ?>" placeholder="مقدار عددی">
									<input type="text" class="hv-input" style="margin-top:6px;" name="hashvich_options[stat_4_unit]" value="<?php echo esc_attr( $options['stat_4_unit'] ); ?>" placeholder="واحد (شعبه)">
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۹: نظرات مشتریان -->
					<div class="hv-tab-pane" id="tab-reviews">
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تنظیمات بخش نظرات مشتریان (Customer Reviews)', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'عنوان بخش', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[reviews_title]" value="<?php echo esc_attr( $options['reviews_title'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'زیرعنوان / میانگین امتیاز', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[reviews_subtitle]" value="<?php echo esc_attr( $options['reviews_subtitle'] ); ?>">
								</div>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن دکمه مشاهده همه نظرات', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[reviews_btn_text]" value="<?php echo esc_attr( $options['reviews_btn_text'] ); ?>">
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'آدرس لینک دکمه', 'hashvich' ); ?></label>
									<input type="url" class="hv-input" name="hashvich_options[reviews_btn_url]" value="<?php echo esc_url( $options['reviews_btn_url'] ); ?>" dir="ltr">
								</div>
							</div>
						</div>
					</div>

					<!-- زبانه ۱۰: تحویل و تسویه‌حساب -->
					<div class="hv-tab-pane" id="tab-delivery">
						<!-- وضعیت سفارش‌گیری رستوران -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'وضعیت پذیرش سفارش و شیفت کاری', 'hashvich' ); ?></h3>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'وضعیت سفارش‌گیری هم‌اکنون', 'hashvich' ); ?></label>
									<select class="hv-select" name="hashvich_options[store_status]">
										<option value="open" <?php selected( $options['store_status'], 'open' ); ?>><?php esc_html_e( 'سفارش‌گیری باز است (فعال)', 'hashvich' ); ?></option>
										<option value="closed" <?php selected( $options['store_status'], 'closed' ); ?>><?php esc_html_e( 'سفارش‌گیری موقتاً بسته است', 'hashvich' ); ?></option>
									</select>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'پیام در زمان بسته بودن سفارش‌گیری', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[store_closed_notice]" value="<?php echo esc_attr( $options['store_closed_notice'] ); ?>">
								</div>
							</div>
						</div>

						<!-- هزینه‌ها و ارسال رایگان -->
						<div class="hv-card">
							<h3 class="hv-card-title"><?php esc_html_e( 'تعرفه‌های ارسال و پیک موتوری', 'hashvich' ); ?></h3>
							<p class="hv-card-desc"><?php esc_html_e( 'این مبالغ مستقیماً در نوار پیشرفت تسویه‌حساب، سبد خرید و فیلتر محاسبه ووکامرس اعمال می‌شوند.', 'hashvich' ); ?></p>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'سقف ارسال رایگان (به تومان)', 'hashvich' ); ?></label>
									<input type="number" step="1000" class="hv-input" name="hashvich_options[free_shipping_threshold]" value="<?php echo esc_attr( $options['free_shipping_threshold'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 320000 تومان (سفارش‌های بالاتر از این مبلغ رایگان ارسال می‌شوند)', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'هزینه ارسال ثابت با پیک موتوری (به تومان)', 'hashvich' ); ?></label>
									<input type="number" step="1000" class="hv-input" name="hashvich_options[flat_shipping_cost]" value="<?php echo esc_attr( $options['flat_shipping_cost'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 35000 تومان', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن زمان تخمینی پیک', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[delivery_eta_text]" value="<?php echo esc_attr( $options['delivery_eta_text'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: ۲۵ تا ۳۵ دقیقه', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن زمان آماده‌سازی تحویل حضوری', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[pickup_eta_text]" value="<?php echo esc_attr( $options['pickup_eta_text'] ); ?>">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: آماده در ۱۲ تا ۱۸ دقیقه', 'hashvich' ); ?></span>
								</div>
							</div>

							<div class="hv-form-row">
								<label class="hv-label"><?php esc_html_e( 'بازه‌های زمانی تحویل (هر خط یک گزینه: مقدار|عنوان)', 'hashvich' ); ?></label>
								<textarea class="hv-textarea" name="hashvich_options[delivery_time_slots]" style="min-height:120px; font-family:monospace; direction:ltr; text-align:left;"><?php echo esc_textarea( $options['delivery_time_slots'] ); ?></textarea>
								<span class="hv-desc"><?php esc_html_e( 'قالب هر خط: slot_key|عنوان نمایشی. مثال: asap|در اسرع وقت (۲۵ تا ۳۵ دقیقه)', 'hashvich' ); ?></span>
							</div>

							<div class="hv-grid-2 hv-form-row">
								<div>
									<label class="hv-label"><?php esc_html_e( 'گزینه‌های انعام پیک (به تومان و جداشده با ویرگول)', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[courier_tips]" value="<?php echo esc_attr( $options['courier_tips'] ); ?>" dir="ltr">
									<span class="hv-desc"><?php esc_html_e( 'پیش‌فرض: 0,20000,30000,50000', 'hashvich' ); ?></span>
								</div>
								<div>
									<label class="hv-label"><?php esc_html_e( 'متن ضمانت بازگشت وجه زیر تسویه‌حساب', 'hashvich' ); ?></label>
									<input type="text" class="hv-input" name="hashvich_options[checkout_guarantee_text]" value="<?php echo esc_attr( $options['checkout_guarantee_text'] ); ?>">
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

			<!-- نوار چسبان ذخیره تغییرات -->
			<div class="hv-save-bar">
				<div class="hv-save-status">
					<span class="dashicons dashicons-yes-alt" style="color:#104a2f; vertical-align:middle;"></span>
					<span><?php esc_html_e( 'پس از اعمال تغییرات، دکمه ذخیره را بفشارید.', 'hashvich' ); ?></span>
				</div>
				<button type="submit" class="hv-btn-primary">
					<span class="dashicons dashicons-saved" style="margin-top:2px;"></span>
					<span><?php esc_html_e( 'ذخیره کلیه تنظیمات قالب', 'hashvich' ); ?></span>
				</button>
			</div>
		</form>
	</div>
	<?php
}
