<?php
/**
 * Single work process fallback.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id  = get_the_ID();
	$step       = (string) get_post_meta( $post_id, '_wp_step_number', true );
	$duration   = (string) get_post_meta( $post_id, '_wp_duration', true );
	$raw_stack  = (string) get_post_meta( $post_id, '_wp_tech_stack', true );
	$stacks     = array_values( array_filter( array_map( 'trim', explode( ',', $raw_stack ) ) ) );
	$audio    = (string) get_post_meta( $post_id, '_wp_audio_url', true );
	$type     = (string) get_post_meta( $post_id, '_wp_video_source_type', true );
	$value    = (string) get_post_meta( $post_id, '_wp_video_value', true );
	$linked   = absint( get_post_meta( $post_id, '_wp_linked_portfolio_id', true ) );
	$terms    = get_the_terms( $post_id, 'process_category' );
	$project  = $linked ? get_post( $linked ) : null;
	?>
	<article id="cps-process-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-process">
		<header id="cps-process-header-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-process__header">
			<?php if ( $step ) : ?><p class="cps-process__step"><?php echo esc_html( $step ); ?></p><?php endif; ?>
			<h1 class="cps-process__title"><?php the_title(); ?></h1>
			<p class="cps-process__meta">
				<?php if ( $duration ) : ?><span><?php echo esc_html( $duration ); ?></span><?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><span><?php echo esc_html( implode( ' · ', wp_list_pluck( $terms, 'name' ) ) ); ?></span><?php endif; ?>
			</p>
			<?php if ( $stacks ) : ?>
				<div id="cps-process-stacks-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-process__stacks">
					<?php foreach ( $stacks as $stack_item ) : ?>
						<?php
						if ( function_exists( 'cps_stack_badge_html' ) ) {
							echo cps_stack_badge_html( $stack_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						} else {
							echo '<span class="cps-process__stack-pill">' . esc_html( $stack_item ) . '</span>';
						}
						?>
					<?php endforeach; ?>
				</div>
				<div id="cps-process-stack-names-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-process__stack-names">
					<?php foreach ( $stacks as $stack_item ) : ?>
						<span class="cps-process__stack-name"><?php echo esc_html( $stack_item ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</header>
		<?php echo cps_work_video_html( $type, $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $audio ) : ?>
			<section id="cps-process-audio-<?php echo esc_attr( (string) $post_id ); ?>" class="cps-process-audio">
				<h2 class="cps-process-audio__title"><?php esc_html_e( 'ฟังคำอธิบายขั้นตอนการทำงาน', 'custom-portfolio-showcase' ); ?></h2>
				<audio controls src="<?php echo esc_url( $audio ); ?>"></audio>
			</section>
		<?php endif; ?>
		<div class="cps-process__content"><?php the_content(); ?></div>
		<?php if ( $project instanceof WP_Post && 'publish' === $project->post_status ) : ?>
			<?php
			$badges = array_merge(
				wp_list_pluck( get_the_terms( $project, 'portfolio_category' ) ?: array(), 'name' ),
				wp_list_pluck( get_the_terms( $project, 'portfolio_type' ) ?: array(), 'name' )
			);
			$client = (string) get_post_meta( $project->ID, '_portfolio_client', true );
			$url    = (string) get_post_meta( $project->ID, '_portfolio_url', true );
			?>
			<aside id="cps-process-project-<?php echo esc_attr( (string) $project->ID ); ?>" class="cps-process-project">
				<h2 class="cps-process-project__label"><?php esc_html_e( 'โปรเจกต์ที่เกี่ยวข้อง', 'custom-portfolio-showcase' ); ?></h2>
				<a class="cps-process-project__card" href="<?php echo esc_url( get_permalink( $project ) ); ?>">
					<?php echo get_the_post_thumbnail( $project, 'large' ); ?>
					<span class="cps-process-project__details">
						<?php if ( $badges ) : ?><span class="cps-process-project__badges"><?php echo esc_html( implode( ' · ', $badges ) ); ?></span><?php endif; ?>
						<strong><?php echo esc_html( get_the_title( $project ) ); ?></strong>
						<?php if ( $client ) : ?><span class="cps-process-project__client"><?php echo esc_html( $client ); ?></span><?php endif; ?>
						<span class="cps-process-project__action"><?php esc_html_e( 'ดูรายละเอียดผลงาน', 'custom-portfolio-showcase' ); ?> <span aria-hidden="true">↗</span></span>
					</span>
				</a>
				<?php if ( $url ) : ?><a class="cps-process-project__external" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'ไปที่เว็บไซต์โปรเจกต์', 'custom-portfolio-showcase' ); ?> <span aria-hidden="true">↗</span></a><?php endif; ?>
			</aside>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
