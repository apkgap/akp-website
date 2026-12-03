<?php
/**
 * Full-screen sheet menu for the mono header.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Apk_Theme_Mono_Mobile_Walker extends Walker_Nav_Menu {

	/**
	 * Opens a submenu list that follows the parent Alpine state.
	 *
	 * @param string   $output Markup.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		unset( $args );
		if ( 0 === (int) $depth ) {
			$output .= '<ul class="sub-menu m-0 list-none flex-col gap-1 pb-2 pl-1" :class="open ? \'flex\' : \'hidden\'">';
			return;
		}
		$output .= '<ul class="sub-menu m-0 flex list-none flex-col gap-1 pl-3">';
	}

	/**
	 * Renders one item, with a chevron when it has children.
	 *
	 * @param string   $output Markup.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 * @param int      $id     Item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		unset( $args, $id );
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$open_attr    = ( $has_children && 0 === (int) $depth ) ? ' x-data="{ open: false }"' : '';
		$link_class   = 0 === (int) $depth
			? 'flex min-w-0 flex-1 items-center py-3.5 text-[1.05rem] font-medium text-[#1b2a4a] no-underline'
			: 'block py-2 text-sm font-medium text-[#1b2a4a] no-underline';

		$output .= '<li id="menu-item-' . (int) $item->ID . '" class="m-0"' . $open_attr . '>';
		$output .= '<div class="flex items-center">';
		$output .= '<a class="' . esc_attr( $link_class ) . '" href="' . esc_url( (string) $item->url ) . '">' . esc_html( (string) $item->title ) . '</a>';
		if ( $has_children && 0 === (int) $depth ) {
			$output .= '<button class="inline-flex size-10 shrink-0 items-center justify-center border-0 bg-transparent p-0 text-[#1b2a4a]" type="button" @click="open = !open" :aria-expanded="open ? \'true\' : \'false\'">';
			$output .= '<span class="screen-reader-text">' . esc_html__( 'เปิดเมนูย่อย', 'apk-theme' ) . '</span>';
			$output .= '<svg class="size-4 transition" :class="open ? \'rotate-90\' : \'\'" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			$output .= '</button>';
		}
		$output .= '</div>';
	}

	/**
	 * Closes the item.
	 *
	 * @param string   $output Markup.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		unset( $item, $depth, $args );
		$output .= '</li>';
	}
}
