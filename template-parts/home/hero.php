<?php
/**
 * بخش hero در صفحه اصلی
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

$highlight    = hashvich_get_option( 'hero_title_highlight', 'خوشمزه' );
$title_main   = hashvich_get_option( 'hero_title_main', "غذای سریع،\nتازه و داغ" );
$desc         = hashvich_get_option( 'hero_description', 'ما آدم‌های گرسنه را به غذایی می‌رسانیم که ارزش انتظارش را دارد، بعد کاری می‌کنیم که این انتظار طولانی نشود. یک لقمه سریع می‌خواهید یا سفره‌ای پرپیمان؟ وعده بعدی‌تان از همین‌جا شروع می‌شود.' );
$btn_text     = hashvich_get_option( 'hero_btn_text', 'همین حالا سفارش دهید' );
$btn_url      = hashvich_get_option( 'hero_btn_url', home_url( '/menu/' ) );
$quote        = hashvich_get_option( 'hero_quote_text', '“بهترین برگری بود که سال‌ها خورده‌ام. ارسالش هم واقعاً سریع بود.”' );
$rating_num   = hashvich_get_option( 'hero_rating_num', '۴.۸' );
$rating_label = hashvich_get_option( 'hero_rating_label', 'بیش از ۱٬۵۰۰ مشتری خوشحال' );
$burger_img   = hashvich_get_option( 'hero_burger_image', '' );
$default_img  = get_template_directory_uri() . '/assets/images/photos/burger-stack.webp';
$burger_src   = ! empty( $burger_img ) ? $burger_img : $default_img;
?>
<section class="on-dark doodles relative overflow-hidden bg-forest text-white">
	<div class="container-page relative grid items-center gap-y-10 pt-8 pb-20 md:pt-14 lg:min-h-[760px] lg:grid-cols-[1.12fr_1fr_0.62fr] lg:gap-x-6 lg:pt-6 lg:pb-24">
		<div class="relative z-10">
			<h1 class="text-[clamp(3.2rem,1.6rem+5.4vw,6rem)] leading-[1.02] font-bold tracking-[-0.03em]">
				<span class="text-sun"><?php echo esc_html( $highlight ); ?></span><br>
				<?php echo nl2br( esc_html( $title_main ) ); ?>
			</h1>
			<p class="mt-8 max-w-[470px] text-[16px] leading-[1.75] text-on-forest-muted">
				<?php echo esc_html( $desc ); ?>
			</p>
			<div class="mt-10">
				<a class="round relative inline-flex select-none items-center justify-center gap-2 whitespace-nowrap rounded-full font-medium transition-[background-color,color,border-color,box-shadow,transform] duration-[var(--duration-fast)] ease-[var(--ease-out)] prs:translate-y-px prs:scale-[0.98] disabled:pointer-events-none disabled:opacity-45 aria-disabled:pointer-events-none aria-disabled:opacity-45 bg-sun text-ink hov:bg-sun-2 hov:shadow-[0_10px_24px_-10px_rgb(247_195_46/0.9)] prs:bg-[#e9b41f] h-14 px-8 text-[17px] group" href="<?php echo esc_url( $btn_url ); ?>" data-discover="true">
					<span><?php echo esc_html( $btn_text ); ?></span>
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-5 transition-transform group-hover:translate-x-0.5" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
				</a>
			</div>
		</div>

		<div class="relative flex flex-col items-center">
			<figure class="mb-4 flex flex-col items-center text-center">
				<span class="inline-flex items-center gap-1">
					<span class="inline-flex" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'امتیاز %s از ۵', 'hashvich' ), $rating_num ) ); ?>">
						<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<span class="relative" style="width: 15px; height: 15px;">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star text-sun" aria-hidden="true" style="width: 15px; height: 15px;"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
							</span>
						<?php endfor; ?>
					</span>
				</span>
				<blockquote class="mt-2 max-w-[300px] text-[15px] leading-snug"><?php echo esc_html( $quote ); ?></blockquote>
			</figure>

			<div class="relative w-full max-w-[380px]">
				<div class="absolute inset-x-[8%] top-[12%] bottom-[2%] rounded-[44%] bg-[radial-gradient(closest-side,rgb(247_195_46/0.28),transparent)]" aria-hidden="true"></div>
				<img alt="<?php echo esc_attr( $title_main ); ?>" class="select-none object-contain relative w-full drop-shadow-[0_40px_40px_rgb(0_0_0/0.45)] motion-safe:animate-float" draggable="false" loading="eager" decoding="async" src="<?php echo esc_url( $burger_src ); ?>">
			</div>
			<svg viewBox="0 0 40 40" class="absolute bottom-[-6%] left-[-4%] size-10 motion-safe:animate-spin-slow lg:left-[-14%]" aria-hidden="true"><path d="M20 2c2 9 6 13 16 15-10 2-14 6-16 16-2-10-6-14-16-16C14 15 18 11 20 2z" fill="var(--color-sun)" transform="rotate(12 20 20)"></path></svg>
		</div>

		<div class="relative hidden flex-col items-start gap-6 lg:flex">
			<div class="relative w-full max-w-[240px]">
				<div class="relative aspect-[0.92]" style="clip-path: url(&quot;#ff-blob&quot;);"><svg width="0" height="0" class="absolute" aria-hidden="true"><clipPath id="ff-blob" clipPathUnits="objectBoundingBox"><circle cx=".27" cy=".19" r=".19"></circle><circle cx=".73" cy=".19" r=".19"></circle><circle cx=".25" cy=".5" r=".2"></circle><circle cx=".75" cy=".5" r=".2"></circle><circle cx=".27" cy=".81" r=".19"></circle><circle cx=".73" cy=".81" r=".19"></circle><rect x=".2" y=".08" width=".6" height=".84" rx=".12"></rect></clipPath></svg><div class="relative size-full bg-[linear-gradient(160deg,#ffd659,#f7a72e)]"><img alt="هات‌داگ با خردل" class="select-none object-contain absolute top-[18%] left-[-14%] w-[128%] -rotate-[22deg]" draggable="false" loading="eager" decoding="async" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/photos/hotdog.webp' ); ?>"><img alt="" class="select-none object-contain absolute bottom-[2%] left-[34%] w-[48%] rotate-[8deg]" draggable="false" loading="eager" decoding="async" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/photos/fries.webp' ); ?>"></div></div>
			</div>
			<div class="flex flex-col gap-2">
				<div class="flex">
					<img alt="" class="round -ml-2.5 size-11 rounded-full border-2 border-forest first:ml-0" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-1.svg' ); ?>" style="z-index: 4;">
					<img alt="" class="round -ml-2.5 size-11 rounded-full border-2 border-forest first:ml-0" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-2.svg' ); ?>" style="z-index: 3;">
					<img alt="" class="round -ml-2.5 size-11 rounded-full border-2 border-forest first:ml-0" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-3.svg' ); ?>" style="z-index: 2;">
					<img alt="" class="round -ml-2.5 size-11 rounded-full border-2 border-forest first:ml-0" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-4.svg' ); ?>" style="z-index: 1;">
				</div>
				<p class="mt-1 text-[15px]"><?php echo esc_html( $rating_label ); ?></p>
				<span class="flex items-center gap-2">
					<span class="inline-flex items-center gap-1">
						<span class="inline-flex" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'امتیاز %s از ۵', 'hashvich' ), $rating_num ) ); ?>">
							<span class="relative" style="width: 16px; height: 16px;">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star text-sun" aria-hidden="true" style="width: 16px; height: 16px;"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
							</span>
						</span>
					</span>
					<span class="text-[15px] font-medium"><?php echo esc_html( $rating_num ); ?></span>
				</span>
			</div>
		</div>

		<a href="#offers" aria-label="<?php esc_attr_e( 'رفتن به پیشنهادها', 'hashvich' ); ?>" class="round absolute right-[clamp(16px,5vw,100px)] bottom-8 hidden size-12 items-center justify-center rounded-full border-[1.5px] border-white/70 text-white transition-colors hover:bg-white hover:text-forest md:flex">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down size-5 motion-safe:animate-bounce" aria-hidden="true"><path d="M12 5v14"></path><path d="m19 12-7 7-7-7"></path></svg>
		</a>
	</div>
</section>
