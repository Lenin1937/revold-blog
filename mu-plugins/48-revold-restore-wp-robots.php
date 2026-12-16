<?php
/**
 * Plugin Name: REVOLD Restore WP robots.txt
 * Description: Undo SmartCrawl Robots Editor hijack (remove_all_actions do_robots + stub). Restores core do_robots so Yoast/MU/Elementor filters apply. Does not enable WPO delay_js.
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SmartCrawl Advanced → Robots.txt Editor hooks template_redirect@999,
 * calls remove_all_actions('do_robots'), then serves a stub
 * "User-agent: *\nDisallow:" without Sitemap lines.
 *
 * Re-attach core do_robots after that hijack so existing robots_txt filters run.
 */
function revold_restore_wp_robots_action() {
	if ( ! function_exists( 'is_robots' ) || ! is_robots() ) {
		return;
	}
	remove_all_actions( 'do_robots' );
	add_action( 'do_robots', 'do_robots' );
}
add_action( 'template_redirect', 'revold_restore_wp_robots_action', 1000 );
