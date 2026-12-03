<?php
/**
 * Portfolio archive with filters.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$settings = cps_get_settings();
$settings['show_category'] = true;
$settings['show_type']     = true;
$settings['accent']        = '#111111';
?>
<main id="cps-archive" class="mx-auto my-8 w-[min(100%-2rem,76rem)]">
	<header id="cps-archive-header" class="cps-archive__header">
		<p id="cps-archive-kicker" class="m-0 text-xs uppercase tracking-[0.14em] text-zinc-500"><?php esc_html_e( 'Portfolio', 'custom-portfolio-showcase' ); ?></p>
		<h1 id="cps-archive-title" class="mb-6 mt-1 text-[clamp(1.6rem,2.5vw,2.2rem)] font-semibold tracking-tight"><?php post_type_archive_title(); ?></h1>
	</header>
	<?php echo cps_render_showcase( 3, 12, $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</main>
<?php
get_footer();
