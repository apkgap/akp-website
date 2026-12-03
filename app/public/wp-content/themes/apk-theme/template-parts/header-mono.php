<?php
/**
 * Clean black-and-white header.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_name = get_bloginfo( 'name' );
$parts     = preg_split( '/\s+/', trim( (string) $site_name ), 2 );
$line_one  = isset( $parts[0] ) ? $parts[0] : $site_name;
$line_two  = isset( $parts[1] ) ? $parts[1] : '';

$works_url   = get_post_type_archive_link( 'portfolio' );
if ( ! is_string( $works_url ) || '' === $works_url ) {
	$works_url = home_url( '/portfolio/' );
}

$socials = apk_theme_header_socials();
?>
<header id="masthead" class="apk-theme-mono sticky top-0 z-40 border-b border-[#111] bg-white text-[#111]">
	<div id="apk-theme-mono-bar" class="apk-theme-mono__bar mx-auto flex w-[min(100%-2.5rem,76rem)] min-h-16 items-center gap-4 min-[900px]:grid min-[900px]:min-h-[5.5rem] min-[900px]:grid-cols-[auto_minmax(0,1fr)_auto_auto] min-[900px]:gap-6">
		<?php if ( has_custom_logo() ) : ?>
			<div id="apk-theme-mono-logo" class="apk-theme-mono__logo apk-theme-mono__logo--image normal-case [&_.custom-logo-link]:flex [&_.custom-logo-link]:items-center [&_.custom-logo-link]:leading-none [&_.custom-logo]:h-[70px] [&_.custom-logo]:w-auto [&_.custom-logo]:max-w-full [&_.custom-logo]:object-contain">
				<?php the_custom_logo(); ?>
			</div>
		<?php else : ?>
			<a id="apk-theme-mono-logo" class="apk-theme-mono__logo flex flex-col text-[0.78rem] font-extrabold uppercase leading-[1.15] tracking-[0.08em] text-[#111] no-underline" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="apk-theme-mono__logo-line"><?php echo esc_html( $line_one ); ?></span>
				<?php if ( '' !== $line_two ) : ?>
					<span class="apk-theme-mono__logo-line"><?php echo esc_html( $line_two ); ?></span>
				<?php endif; ?>
			</a>
		<?php endif; ?>

		<nav id="apk-theme-mono-nav" class="apk-theme-mono__nav hidden justify-center min-[900px]:flex" aria-label="<?php esc_attr_e( 'เมนูหลัก', 'apk-theme' ); ?>">
			<?php
			$apk_theme_mono_link_class = "text-[0.95rem] font-semibold uppercase tracking-[0.12em] text-[#111] no-underline before:mr-1 before:content-['['] after:ml-1 after:content-[']'] hover:opacity-55";
			$apk_theme_mono_sub_class  = 'text-sm font-medium normal-case tracking-normal text-[#111] no-underline hover:opacity-55';
			$apk_theme_mono_link_filter = static function ( $atts, $item, $args, $depth ) use ( $apk_theme_mono_link_class, $apk_theme_mono_sub_class ) {
				unset( $item );
				$menu_id = is_object( $args ) ? (string) ( $args->menu_id ?? '' ) : '';
				if ( 'apk-theme-mono-menu' === $menu_id && 0 === (int) $depth ) {
					$atts['class'] = trim( ( isset( $atts['class'] ) ? (string) $atts['class'] : '' ) . ' ' . $apk_theme_mono_link_class );
				} else {
					$atts['class'] = trim( ( isset( $atts['class'] ) ? (string) $atts['class'] : '' ) . ' ' . $apk_theme_mono_sub_class );
				}
				return $atts;
			};
			$apk_theme_mono_item_filter = static function ( $classes, $item, $args, $depth ) {
				unset( $item );
				$menu_id = is_object( $args ) ? (string) ( $args->menu_id ?? '' ) : '';
				if ( 'apk-theme-mono-menu' === $menu_id && 0 === (int) $depth ) {
					$classes[] = 'group/item';
				}
				return $classes;
			};
			$apk_theme_mono_sub_filter = static function ( $classes, $args, $depth ) {
				$menu_id = is_object( $args ) ? (string) ( $args->menu_id ?? '' ) : '';
				if ( 'apk-theme-mono-menu' === $menu_id && 0 === (int) $depth ) {
					$classes[] = 'absolute';
					$classes[] = 'left-0';
					$classes[] = 'right-0';
					$classes[] = 'top-full';
					$classes[] = 'z-50';
					$classes[] = 'm-0';
					$classes[] = 'hidden';
					$classes[] = 'list-none';
					$classes[] = 'grid-cols-2';
					$classes[] = 'gap-x-10';
					$classes[] = 'gap-y-3';
					$classes[] = 'border-t';
					$classes[] = 'border-[#111]';
					$classes[] = 'bg-white';
					$classes[] = 'px-[max(1.25rem,calc((100%-76rem)/2))]';
					$classes[] = 'py-6';
					$classes[] = 'group-hover/item:grid';
					$classes[] = 'group-focus-within/item:grid';
				}
				return $classes;
			};
			add_filter( 'nav_menu_link_attributes', $apk_theme_mono_link_filter, 10, 4 );
			add_filter( 'nav_menu_css_class', $apk_theme_mono_item_filter, 10, 4 );
			add_filter( 'nav_menu_submenu_css_class', $apk_theme_mono_sub_filter, 10, 3 );
			$apk_theme_mono_menu = array(
				'theme_location' => 'menu-1',
				'container'      => false,
				'menu_class'     => 'apk-theme-mono__menu m-0 flex list-none gap-[1.6rem] p-0',
				'menu_id'        => 'apk-theme-mono-menu',
				'depth'          => 2,
				'fallback_cb'    => false,
			);
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu( $apk_theme_mono_menu );
			} else {
				echo '<ul id="apk-theme-mono-menu" class="apk-theme-mono__menu m-0 flex list-none gap-[1.6rem] p-0"><li class="menu-item"><a class="' . esc_attr( $apk_theme_mono_link_class ) . '" href="' . esc_url( $works_url ) . '">' . esc_html__( 'ผลงาน', 'apk-theme' ) . '</a></li></ul>';
			}
			?>
		</nav>

		<?php if ( $socials ) : ?>
		<ul id="apk-theme-mono-social" class="apk-theme-mono__social m-0 hidden list-none items-center gap-1.5 p-0" hidden>
			<?php foreach ( $socials as $index => $social ) : ?>
				<?php if ( '' === $social['url'] ) { continue; } ?>
				<li class="apk-theme-mono__social-item">
					<a id="apk-theme-mono-social-<?php echo esc_attr( (string) $index ); ?>" class="apk-theme-mono__social-link inline-flex size-8 items-center justify-center text-[#111] no-underline hover:opacity-55" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo apk_theme_social_icon_svg( $social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						<span class="screen-reader-text"><?php echo esc_html( $social['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>

		<button id="apk-theme-mono-contact" class="apk-theme-mono__contact hidden items-center gap-1.5 border-0 bg-transparent p-0 text-[0.95rem] font-bold uppercase tracking-[0.14em] text-[#111] underline underline-offset-[0.28rem] min-[900px]:inline-flex" type="button" @click="contactOpen = true">
			<span><?php esc_html_e( 'ติดต่อ', 'apk-theme' ); ?></span>
			<svg class="size-[0.95rem]" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</button>

		<div id="apk-theme-mono-toggle-wrap" class="relative ml-auto min-[900px]:hidden">
			<button id="apk-theme-mono-toggle" class="apk-theme-mono__toggle inline-flex size-10 items-center justify-center border-0 bg-transparent p-0 text-[#111]" type="button" @click="mobileMenuOpen = true" :aria-expanded="mobileMenuOpen ? 'true' : 'false'" aria-controls="apk-theme-mono-drawer">
				<span class="screen-reader-text"><?php esc_html_e( 'เปิดเมนู', 'apk-theme' ); ?></span>
				<svg class="size-[1.15rem]" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
			</button>
		</div>
	</div>

	<div id="apk-theme-mono-drawer" class="apk-theme-mono__drawer fixed inset-0 z-[70] flex flex-col bg-[#102433]/45 px-3 pt-3 min-[900px]:hidden" x-show="mobileMenuOpen" x-cloak x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @keydown.escape.window="mobileMenuOpen = false">
		<div id="apk-theme-mono-sheet-bar" class="flex items-center gap-1 rounded-full bg-white px-2 py-1.5 shadow-[0_8px_24px_rgba(0,0,0,0.12)]">
			<button id="apk-theme-mono-sheet-close" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full border-0 bg-transparent p-0 text-[#1b2a4a]" type="button" @click="mobileMenuOpen = false" aria-label="<?php esc_attr_e( 'ปิดเมนู', 'apk-theme' ); ?>">
				<svg class="size-5" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
			</button>
			<div id="apk-theme-mono-sheet-logo" class="flex min-w-0 flex-1 items-center justify-center pr-10 [&_.custom-logo]:h-8 [&_.custom-logo]:w-auto [&_img]:h-8 [&_img]:w-auto">
				<?php
				$apk_theme_logo_id = (int) get_theme_mod( 'custom_logo' );
				if ( $apk_theme_logo_id ) {
					echo '<a class="inline-flex items-center" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
					echo wp_get_attachment_image( $apk_theme_logo_id, 'medium', false, array( 'class' => 'h-8 w-auto' ) );
					echo '</a>';
				} else {
					echo '<a class="text-sm font-bold text-[#1b2a4a] no-underline" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( $site_name ) . '</a>';
				}
				?>
			</div>
		</div>
		<div id="apk-theme-mono-sheet" class="mt-3 min-h-0 flex-1 overflow-auto rounded-t-[1.6rem] bg-white px-6 pb-10 pt-7">
			<?php
			$apk_theme_mono_menu['menu_id']    = 'apk-theme-mono-menu-mobile';
			$apk_theme_mono_menu['menu_class'] = 'apk-theme-mono__menu apk-theme-mono__menu--mobile m-0 flex list-none flex-col p-0';
			$apk_theme_mono_menu['walker']     = new Apk_Theme_Mono_Mobile_Walker();
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu( $apk_theme_mono_menu );
			} else {
				echo '<ul id="apk-theme-mono-menu-mobile" class="m-0 flex list-none flex-col p-0"><li><a class="flex py-3.5 text-[1.05rem] font-medium text-[#1b2a4a] no-underline" href="' . esc_url( $works_url ) . '">' . esc_html__( 'ผลงาน', 'apk-theme' ) . '</a></li></ul>';
			}
			remove_filter( 'nav_menu_link_attributes', $apk_theme_mono_link_filter, 10 );
			remove_filter( 'nav_menu_css_class', $apk_theme_mono_item_filter, 10 );
			remove_filter( 'nav_menu_submenu_css_class', $apk_theme_mono_sub_filter, 10 );
			?>
			<?php if ( $socials ) : ?>
				<ul id="apk-theme-mono-sheet-contact" class="m-0 mt-6 flex list-none flex-col gap-4 border-t border-[#111] p-0 pt-6">
					<?php foreach ( $socials as $index => $social ) : ?>
						<li id="apk-theme-mono-sheet-contact-<?php echo esc_attr( (string) $index ); ?>" class="flex items-center gap-3">
							<span class="inline-flex size-9 shrink-0 items-center justify-center text-[#1b2a4a]"><?php echo apk_theme_social_icon_svg( $social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<div class="min-w-0 flex-1">
								<?php if ( '' !== $social['url'] ) : ?>
									<a class="text-[1.05rem] font-medium text-[#1b2a4a] no-underline" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( '' !== $social['label'] ? $social['label'] : $social['url'] ); ?></a>
								<?php else : ?>
									<p class="m-0 text-[1.05rem] font-medium text-[#1b2a4a]"><?php echo esc_html( $social['label'] ); ?></p>
								<?php endif; ?>
							</div>
							<?php if ( (int) $social['qr'] > 0 ) : ?>
								<?php echo wp_get_attachment_image( (int) $social['qr'], 'thumbnail', false, array( 'class' => 'size-14 object-contain' ) ); ?>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<div id="apk-theme-mono-contact-pop" class="fixed inset-0 z-[80] flex items-end justify-center bg-black/50 p-4 sm:items-center" x-show="contactOpen" x-cloak @click.self="contactOpen = false" @keydown.escape.window="contactOpen = false">
		<div id="apk-theme-mono-contact-dialog" class="max-h-[85vh] w-full max-w-lg overflow-auto bg-white p-6 text-[#111]" role="dialog" aria-modal="true" aria-labelledby="apk-theme-mono-contact-title">
			<div class="mb-4 flex items-center justify-between gap-4">
				<h2 id="apk-theme-mono-contact-title" class="m-0 text-lg font-semibold"><?php esc_html_e( 'ติดต่อ', 'apk-theme' ); ?></h2>
				<button id="apk-theme-mono-contact-close" class="inline-flex size-9 items-center justify-center border-0 bg-transparent p-0 text-[#111]" type="button" @click="contactOpen = false" aria-label="<?php esc_attr_e( 'ปิด', 'apk-theme' ); ?>">
					<svg class="size-5" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
				</button>
			</div>
			<ul id="apk-theme-mono-contact-list" class="m-0 flex list-none flex-col gap-4 p-0">
				<?php foreach ( $socials as $index => $social ) : ?>
					<li id="apk-theme-mono-contact-item-<?php echo esc_attr( (string) $index ); ?>" class="flex items-center gap-3">
						<span class="inline-flex size-9 shrink-0 items-center justify-center"><?php echo apk_theme_social_icon_svg( $social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<div class="min-w-0 flex-1">
							<?php if ( '' !== $social['url'] ) : ?>
								<a class="text-sm font-semibold text-[#111] underline" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( '' !== $social['label'] ? $social['label'] : $social['url'] ); ?></a>
							<?php else : ?>
								<p class="m-0 text-sm font-semibold"><?php echo esc_html( $social['label'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( (int) $social['qr'] > 0 ) : ?>
							<?php echo wp_get_attachment_image( (int) $social['qr'], 'thumbnail', false, array( 'class' => 'size-16 object-contain' ) ); ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</header>
