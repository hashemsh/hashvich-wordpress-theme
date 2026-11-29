<?php
/**
 * چارچوب کلی صفحه پرداخت و تسویه‌حساب هاشویچ
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

// اگر کاربر در صفحه تایید ثبت سفارش (order-received) باشد
if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) :
	$order_id  = absint( get_query_var( 'order-received' ) );
	$order_key = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
	$order     = $order_id ? wc_get_order( $order_id ) : false;
	$is_valid  = $order && $order->get_order_key() === $order_key;
	?>
	<main id="main" class="min-h-[70vh]">
		<?php get_template_part( 'template-parts/checkout/hero' ); ?>
		<div class="container-page py-16 hv-checkout-empty-view">
			<div class="mx-auto max-w-xl rounded-[var(--radius-lg)] border bg-white p-8 md:p-10 shadow-sm text-center">
				<div class="mx-auto flex size-16 items-center justify-center rounded-full bg-lime-soft text-leaf">
					<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle-2"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>
				</div>
				<h2 class="mt-4 text-[24px] font-bold text-ink"><?php esc_html_e( 'سفارش شما با موفقیت ثبت شد!', 'hashvich' ); ?></h2>
				<p class="mt-2 text-[15px] text-muted"><?php esc_html_e( 'سفارش شما به آشپزخانه ارسال شد و به زودی داغ و تازه آماده می‌شود.', 'hashvich' ); ?></p>

				<?php if ( $is_valid ) : ?>
					<div class="mt-6 rounded-[var(--radius-md)] bg-card border border-line/50 p-5 text-right text-[14px] space-y-2.5">
						<div class="flex items-center justify-between">
							<span class="text-muted"><?php esc_html_e( 'شماره سفارش:', 'hashvich' ); ?></span>
							<span class="font-bold text-ink tabular-nums">#<?php echo esc_html( hashvich_to_persian_num( $order->get_order_number() ) ); ?></span>
						</div>
						<div class="flex items-center justify-between">
							<span class="text-muted"><?php esc_html_e( 'مبلغ کل:', 'hashvich' ); ?></span>
							<span class="font-bold text-forest tabular-nums"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
						</div>
						<div class="flex items-center justify-between">
							<span class="text-muted"><?php esc_html_e( 'روش پرداخت:', 'hashvich' ); ?></span>
							<span class="font-medium text-ink"><?php echo esc_html( $order->get_payment_method_title() ); ?></span>
						</div>
					</div>
				<?php endif; ?>

				<div class="mt-7 flex flex-wrap items-center justify-center gap-3">
					<a href="<?php echo esc_url( home_url( '/orders/' ) ); ?>" class="round inline-flex items-center justify-center rounded-full bg-forest px-6 py-3 text-[15px] font-semibold text-white hover:bg-leaf transition-colors">
						<?php esc_html_e( 'پیگیری سفارش‌های من', 'hashvich' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="round inline-flex items-center justify-center rounded-full bg-sun px-6 py-3 text-[15px] font-semibold text-ink hover:bg-sun-2 transition-colors">
						<?php esc_html_e( 'بازگشت به منو', 'hashvich' ); ?>
					</a>
				</div>
			</div>
		</div>
	</main>
	<?php
	return;
endif;

// اگر سبد خرید خالی باشد
if ( ! WC()->cart || WC()->cart->is_empty() ) :
	?>
	<main id="main" class="min-h-[70vh]">
		<?php get_template_part( 'template-parts/checkout/hero' ); ?>
		<div class="container-page py-16 text-center hv-checkout-empty-view">
			<div class="mx-auto max-w-md rounded-[var(--radius-lg)] border bg-white p-8 shadow-sm">
				<div class="mx-auto flex size-16 items-center justify-center rounded-full bg-lime-soft text-leaf">
					<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
				</div>
				<h2 class="mt-4 text-[20px] font-semibold text-ink"><?php esc_html_e( 'سبد خرید شما خالی است', 'hashvich' ); ?></h2>
				<p class="mt-2 text-[14px] text-muted"><?php esc_html_e( 'برای ثبت سفارش، ابتدا غذای مورد علاقه خود را به سبد خرید اضافه کنید.', 'hashvich' ); ?></p>
				<div class="mt-6">
					<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="round inline-flex items-center justify-center rounded-full bg-sun px-6 py-3 text-[15px] font-semibold text-ink hover:bg-sun-2">
						<?php esc_html_e( 'مشاهده منوی غذاها', 'hashvich' ); ?>
					</a>
				</div>
			</div>
		</div>
	</main>
	<?php
	return;
endif;
?>

<main id="main" class="min-h-[70vh]">
	<!-- هدر سبز بنر پرداخت -->
	<?php get_template_part( 'template-parts/checkout/hero' ); ?>

	<!-- فرم اصلی پرداخت و تسویه‌حساب -->
	<form id="hv-checkout-form"
		  name="checkout"
		  method="post"
		  class="checkout woocommerce-checkout container-page hv-checkout-grid"
		  action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
		  enctype="multipart/form-data">

		<?php
		// اکشن قبل از فرم پرداخت
		do_action( 'woocommerce_before_checkout_form', WC()->checkout() );
		?>

		<!-- گرید دو ستونه: ۵ مرحله در یک ستون و سایدبار در ستون دیگر -->
		<div class="grid gap-8 lg:grid-cols-[1.5fr_1fr] lg:gap-10">
			<!-- ۵ مرحله تسویه حساب (ستون راست) -->
			<?php get_template_part( 'template-parts/checkout/steps' ); ?>

			<!-- سایدبار بررسی سفارش و پرداخت (ستون چپ) -->
			<?php get_template_part( 'template-parts/checkout/review' ); ?>
		</div>

		<!-- فیلدهای امنیتی و توکن ووکامرس -->
		<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>

		<!-- فیلدهای مخفی اجباری ووکامرس — کشور ایران به صورت ثابت -->
		<input type="hidden" name="billing_country" value="IR" />
		<input type="hidden" name="billing_state" value="" />

		<?php do_action( 'woocommerce_after_checkout_form', WC()->checkout() ); ?>
	</form>
</main>
