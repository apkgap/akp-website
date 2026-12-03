<?php
/**
 * Work process archive.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="cps-work-archive" class="mx-auto my-8 w-[min(100%-2rem,76rem)]">
	<header class="cps-archive__header">
		<p class="m-0 text-xs uppercase tracking-[0.14em] text-zinc-500"><?php esc_html_e( 'Work Process', 'custom-portfolio-showcase' ); ?></p>
		<h1 class="mb-6 mt-1 text-[clamp(1.6rem,2.5vw,2.2rem)] font-semibold tracking-tight"><?php post_type_archive_title(); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="cps__grid grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
			<?php
			$items = array();
			while ( have_posts() ) :
				the_post();
				$id    = get_the_ID();
				$terms = get_the_terms( $id, 'process_category' );
				$stack = (string) get_post_meta( $id, '_wp_tech_stack', true );

				$items[] = array(
					'id'          => $id,
					'title'       => get_the_title(),
					'permalink'   => get_permalink(),
					'thumb'       => get_the_post_thumbnail_url( $id, 'large' ),
					'categories'  => is_array( $terms ) ? wp_list_pluck( $terms, 'name' ) : array(),
					'types'       => array(),
					'client'      => '',
					'tech_stacks' => array_filter( array_map( 'trim', explode( ',', $stack ) ) ),
				);
			endwhile;
			echo cps_render_cards( $items, 'cps-work-archive', array( 'lightbox' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
		<div class="mt-8"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p><?php esc_html_e( 'ยังไม่มีบทความขั้นตอนการทำงาน', 'custom-portfolio-showcase' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
