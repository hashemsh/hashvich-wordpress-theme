<?php
/**
 * تمپلیت اختصاصی صفحه اصلی هاشویچ
 *
 * @package Hashvich
 */

defined( 'ABSPATH' ) || exit;

get_header();

$default_sections = array( 'hero', 'offers', 'picks', 'categories', 'deals', 'process', 'reviews' );
$sections_order   = hashvich_get_option( 'home_sections_order', $default_sections );

if ( ! is_array( $sections_order ) || empty( $sections_order ) ) {
	$sections_order = $default_sections;
}
?>

<main id="main" class="min-h-[70vh]">
	<?php
	foreach ( $sections_order as $section_key ) {
		$is_enabled = hashvich_get_option( "section_{$section_key}_enabled", true );
		if ( $is_enabled ) {
			get_template_part( 'template-parts/home/' . sanitize_key( $section_key ) );
		}
	}
	?>
</main>

<?php
get_footer();
