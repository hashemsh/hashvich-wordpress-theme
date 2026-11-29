<?php
/**
 * بخش reviews در صفحه اصلی
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

$reviews_title    = hashvich_get_option( 'reviews_title', 'هفته‌ای محبوب بیش از ۱٬۵۰۰ نفر' );
$reviews_subtitle = hashvich_get_option( 'reviews_subtitle', 'میانگین ۴٫۸ از سفارش‌های تأییدشده' );
$reviews_btn_text = hashvich_get_option( 'reviews_btn_text', 'خواندن همه نظرات' );
$reviews_btn_url  = hashvich_get_option( 'reviews_btn_url', home_url( '/reviews/' ) );
?>
<section class="container-page pt-24 pb-24 md:pt-28 md:pb-28" aria-labelledby="loved">
	<div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:gap-8">
		<h2 class="text-[clamp(1.35rem,1.05rem+0.85vw,1.85rem)] leading-normal font-bold">
			<span id="loved"><?php echo esc_html( $reviews_title ); ?></span>
		</h2>
		<div class="flex max-w-[440px] flex-col gap-3 md:items-end">
			<p class="text-[14px] leading-relaxed text-muted">
				<span class="inline-flex items-center gap-2 text-ink">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star size-4 text-sun" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
					<?php echo esc_html( $reviews_subtitle ); ?>
				</span>
			</p>
			<a class="round relative inline-flex select-none items-center justify-center gap-2 whitespace-nowrap rounded-full font-medium transition-[background-color,color,border-color,box-shadow,transform] duration-[var(--duration-fast)] ease-[var(--ease-out)] prs:translate-y-px prs:scale-[0.98] disabled:pointer-events-none disabled:opacity-45 aria-disabled:pointer-events-none aria-disabled:opacity-45 border-[1.5px] border-leaf text-leaf hov:bg-leaf hov:text-white prs:bg-forest-2 prs:text-white h-10 px-4 text-[14px] self-start" href="<?php echo esc_url( $reviews_btn_url ); ?>" data-discover="true">
				<span><?php echo esc_html( $reviews_btn_text ); ?></span>
			</a>
		</div>
	</div>

	<div class="mt-10 grid gap-6 md:grid-cols-3">
		<div>
			<figure class="flex h-full flex-col gap-4 rounded-[var(--radius-md)] p-6 bg-card">
				<span class="inline-flex items-center gap-1">
					<span class="inline-flex" role="img" aria-label="امتیاز ۵ از ۵">
						<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="lucide lucide-star text-sun" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
						<?php endfor; ?>
					</span>
				</span>
				<blockquote class="flex-1 text-[16px] leading-relaxed">بهترین برگری که سال‌ها خورده‌ام. در ۲۲ دقیقه رسید و نانش هنوز گرم بود. دوباره سفارش دادم.</blockquote>
				<figcaption class="flex items-center gap-3">
					<img alt="" class="round size-11 rounded-full" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-1.svg' ); ?>">
					<div class="min-w-0">
						<p class="text-[15px] font-semibold">سارا محمدی</p>
						<p class="truncate text-[13px] text-muted"><a class="hover:underline max-sm:inline-flex max-sm:min-h-10 max-sm:items-center" href="<?php echo esc_url( home_url( '/dish/' ) ); ?>" data-discover="true">برگر ویژه هاشویچ</a>, ۱۱ آبان</p>
					</div>
				</figcaption>
			</figure>
		</div>

		<div>
			<figure class="flex h-full flex-col gap-4 rounded-[var(--radius-md)] p-6 bg-card">
				<span class="inline-flex items-center gap-1">
					<span class="inline-flex" role="img" aria-label="امتیاز ۵ از ۵">
						<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="lucide lucide-star text-sun" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
						<?php endfor; ?>
					</span>
				</span>
				<blockquote class="flex-1 text-[16px] leading-relaxed">خمیر واقعاً خمیرمایه‌ای و ریحانش تازه بود. حالا سفارش هر جمعه شب ماست.</blockquote>
				<figcaption class="flex items-center gap-3">
					<img alt="" class="round size-11 rounded-full" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-2.svg' ); ?>">
					<div class="min-w-0">
						<p class="text-[15px] font-semibold">امیر تهرانی</p>
						<p class="truncate text-[13px] text-muted"><a class="hover:underline max-sm:inline-flex max-sm:min-h-10 max-sm:items-center" href="<?php echo esc_url( home_url( '/dish/' ) ); ?>" data-discover="true">پیتزا مارگاریتا</a>, ۷ آبان</p>
					</div>
				</figcaption>
			</figure>
		</div>

		<div>
			<figure class="flex h-full flex-col gap-4 rounded-[var(--radius-md)] p-6 bg-card">
				<span class="inline-flex items-center gap-1">
					<span class="inline-flex" role="img" aria-label="امتیاز ۴ از ۵">
						<?php for ( $i = 0; $i < 4; $i++ ) : ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="lucide lucide-star text-sun" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
						<?php endfor; ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="lucide lucide-star text-sun" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg>
					</span>
				</span>
				<blockquote class="flex-1 text-[16px] leading-relaxed">پرس بزرگ و ترد، و سس جدا می‌آید پس هیچ‌چیز خمیر نمی‌شود. کاش پنیر فتا بیشتری داشت.</blockquote>
				<figcaption class="flex items-center gap-3">
					<img alt="" class="round size-11 rounded-full" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/people/avatar-3.svg' ); ?>">
					<div class="min-w-0">
						<p class="text-[15px] font-semibold">نگار کریمی</p>
						<p class="truncate text-[13px] text-muted"><a class="hover:underline max-sm:inline-flex max-sm:min-h-10 max-sm:items-center" href="<?php echo esc_url( home_url( '/dish/' ) ); ?>" data-discover="true">سالاد باغ تازه</a>, ۲ آبان</p>
					</div>
				</figcaption>
			</figure>
		</div>
	</div>
</section>
