<?php
/**
 * The starter menu.
 *
 * The theme's headers use a Navigation block with no menu of its own, which
 * shows the site's latest menu. On a site with no menu at all, WordPress
 * creates one that lists every page: on a new store, Checkout with Receipt,
 * Transaction Failed, Order History, and Confirmation under it. Digimia gives
 * that first menu Home and Shop instead. A site that already has a menu,
 * block or classic, keeps it: WordPress creates this one only when there is
 * none, so the demo's menus and a menu from a previous theme are untouched.
 *
 * Shop needs Easy Digital Downloads. Without it the menu starts with Home
 * only, and Shop is added once EDD is active, unless the owner has edited the
 * menu by then.
 *
 * @package digimia
 */

declare(strict_types=1);

namespace Digimia;

/**
 * The block markup WordPress writes into the menu it creates.
 */
const PAGE_LIST_MENU = '<!-- wp:page-list /-->';

/**
 * The starter menu's links, as Navigation Link blocks.
 *
 * @param bool $with_shop Whether to add the Shop link (EDD's product archive).
 */
function starter_menu_content( bool $with_shop ): string {
	$links = array( __( 'Home', 'digimia' ) => home_url( '/' ) );

	if ( $with_shop ) {
		$links[ __( 'Shop', 'digimia' ) ] = edd_archive_url();
	}

	$content = '';
	foreach ( $links as $label => $url ) {
		$content .= serialize_block(
			array(
				'blockName'    => 'core/navigation-link',
				'attrs'        => array(
					'label'          => $label,
					'url'            => $url,
					'kind'           => 'custom',
					'isTopLevelLink' => true,
				),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
	}

	return $content;
}

/**
 * Whether WordPress is looking for a fallback menu, and may create one.
 *
 * @param bool|null $state True or false to set it; null to read it.
 */
function finding_fallback_menu( ?bool $state = null ): bool {
	static $finding = false;

	if ( null !== $state ) {
		$finding = $state;
	}

	return $finding;
}

/**
 * Note that WordPress may create its fallback menu next. The filter runs
 * just before it does (WP_Navigation_Fallback::get_fallback()).
 *
 * @param bool $create Whether WordPress may create a fallback menu.
 * @return bool
 */
function watch_fallback_menu( $create ) {
	finding_fallback_menu( (bool) $create );
	return $create;
}
add_filter( 'wp_navigation_should_create_fallback', __NAMESPACE__ . '\watch_fallback_menu', 99 );

/**
 * Give the menu WordPress creates the starter links instead of a page list.
 *
 * Only that insert matches: a new Navigation menu, while WordPress looks for
 * a fallback, holding exactly WordPress's default page list. A menu WordPress
 * converts from a classic menu has other content and is kept as it is.
 *
 * @param array<string, mixed> $data    Slashed post data to insert.
 * @param array<string, mixed> $postarr Slashed post data as passed in.
 * @return array<string, mixed>
 */
function starter_menu( array $data, array $postarr ): array {
	if (
		! finding_fallback_menu()
		|| 'wp_navigation' !== $data['post_type']
		|| ! empty( $postarr['ID'] )
		|| PAGE_LIST_MENU !== wp_unslash( $data['post_content'] )
	) {
		return $data;
	}

	finding_fallback_menu( false );

	$with_shop            = post_type_exists( 'download' );
	$content              = starter_menu_content( $with_shop );
	$data['post_content'] = wp_slash( $content );

	if ( ! $with_shop ) {
		set_theme_mod( 'starter_menu', $content );
	}

	return $data;
}
add_filter( 'wp_insert_post_data', __NAMESPACE__ . '\starter_menu', 10, 2 );

/**
 * Add Shop to a Home-only starter menu once EDD is active, if the menu is
 * still exactly as the theme wrote it.
 */
function starter_menu_add_shop(): void {
	$content = get_theme_mod( 'starter_menu' );

	if ( ! $content || ! post_type_exists( 'download' ) ) {
		return;
	}

	remove_theme_mod( 'starter_menu' );

	$menus = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'no_found_rows'  => true,
		)
	);

	foreach ( $menus as $menu ) {
		if ( $content === $menu->post_content ) {
			wp_update_post(
				array(
					'ID'           => $menu->ID,
					'post_content' => wp_slash( starter_menu_content( true ) ),
				)
			);
			return;
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\starter_menu_add_shop', 99 );
