<?php
/**
 * Single portfolio fallback.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id     = get_the_ID();
	$client      = (string) get_post_meta( $post_id, '_portfolio_client', true );
	$url         = (string) get_post_meta( $post_id, '_portfolio_url', true );
	$year        = (string) get_post_meta( $post_id, '_portfolio_year', true );
	$gallery     = get_post_meta( $post_id, '_portfolio_gallery', true );
	$gallery     = is_array( $gallery ) ? $gallery : array();
	$tech_stacks = function_exists( 'get_portfolio_tech_stacks' ) ? get_portfolio_tech_stacks( $post_id ) : array();
	$terms       = wp_get_post_terms( $post_id, 'portfolio_category', array( 'fields' => 'ids' ) );
	$related_args = array(
		'post_type'      => 'portfolio',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
	);
	if ( $terms && ! is_wp_error( $terms ) ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'portfolio_category',
				'field'    => 'term_id',
				'terms'    => $terms,
			),
		);
	}
	$related = new WP_Query( $related_args );
	?>
	<article id="cps-single-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single">
		<div class="cps-single__info">
			<p class="cps-single__kicker"><?php echo esc_html( implode( ' · ', wp_list_pluck( get_the_terms( $post_id, 'portfolio_category' ) ?: array(), 'name' ) ) ); ?></p>
			<h1 class="cps-single__title"><?php the_title(); ?></h1>
			<?php if ( ! empty( $tech_stacks ) ) : ?>
				<div id="cps-single-tech-stack-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__tech-stack">
					<p class="cps-single__tech-label"><?php esc_html_e( 'Tech Stack', 'custom-portfolio-showcase' ); ?></p>
					<div id="cps-single-stacks-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__stacks">
						<?php foreach ( $tech_stacks as $stack_item ) : ?>
							<?php
							if ( function_exists( 'cps_render_tech_stack_item_html' ) ) {
								echo cps_render_tech_stack_item_html( $stack_item, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						<?php endforeach; ?>
					</div>
					<div id="cps-single-stack-names-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__stack-names">
						<?php foreach ( $tech_stacks as $stack_item ) : ?>
							<span class="cps-single__stack-name"><?php echo esc_html( (string) ( $stack_item['name'] ?? '' ) ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<div class="cps-single__content"><?php the_content(); ?></div>
			<dl class="cps-single__meta">
				<?php if ( $client ) : ?>
					<div id="cps-single-client-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__row"><dt><?php esc_html_e( 'Client', 'custom-portfolio-showcase' ); ?></dt><dd><?php echo esc_html( $client ); ?></dd></div>
				<?php endif; ?>
				<?php
				$company = (string) get_post_meta( $post_id, '_portfolio_company', true );
				$logo_id = absint( get_post_meta( $post_id, '_portfolio_company_logo', true ) );
				if ( $company || $logo_id ) :
					?>
					<div id="cps-single-company-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__row">
						<dt><?php esc_html_e( 'Studio', 'custom-portfolio-showcase' ); ?></dt>
						<dd><?php echo $logo_id ? wp_get_attachment_image( $logo_id, 'thumbnail' ) : ''; ?><?php echo esc_html( $company ); ?></dd>
					</div>
				<?php endif; ?>
				<?php if ( $year ) : ?>
					<div id="cps-single-year-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__row"><dt><?php esc_html_e( 'Year', 'custom-portfolio-showcase' ); ?></dt><dd><?php echo esc_html( $year ); ?></dd></div>
				<?php endif; ?>
			</dl>
			<?php if ( $url ) : ?>
				<a id="cps-single-visit-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-single__visit" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit project', 'custom-portfolio-showcase' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="cps-single__gallery">
			<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?>
			<?php foreach ( $gallery as $attachment_id ) : ?>
				<?php echo wp_get_attachment_image( (int) $attachment_id, 'large' ); ?>
			<?php endforeach; ?>
		</div>
	</article>
	<?php if ( $related->have_posts() ) : ?>
		<section id="cps-related" class="cps-related">
			<h2 class="cps-related__title"><?php esc_html_e( 'Related projects', 'custom-portfolio-showcase' ); ?></h2>
			<div class="cps-related__grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					?>
					<a id="cps-related-<?php echo esc_attr( (string) get_the_ID() ); ?>" class="cps-related__item" href="<?php the_permalink(); ?>">
						<span class="cps-related__media"><?php the_post_thumbnail( 'medium' ); ?></span>
						<span class="cps-related__name"><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
