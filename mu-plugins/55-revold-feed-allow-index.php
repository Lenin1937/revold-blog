<?php
/**
 * Plugin Name: REVOLD Feed Allow Index (News)
 * Description: Remove X-Robots-Tag noindex on RSS/Atom feeds so Google News / Publisher Center can list feeds. Keeps noindex on comment feeds.
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether current request is a content feed we want discoverable (not comments).
 */
function rvblog_is_indexable_content_feed() {
	if ( ! is_feed() ) {
		return false;
	}
	// Comment feeds stay noindex.
	if ( is_comment_feed() ) {
		return false;
	}
	return true;
}

/**
 * Strip noindex robots headers on content feeds.
 * Runs late so it wins over Yoast / residual plugins.
 */
function rvblog_feed_clear_noindex_header() {
	if ( ! rvblog_is_indexable_content_feed() ) {
		return;
	}
	if ( ! headers_sent() ) {
		header_remove( 'X-Robots-Tag' );
		// Explicit allow for picky validators / some crawlers.
		header( 'X-Robots-Tag: index, follow', true );
	}
}
add_action( 'template_redirect', 'rvblog_feed_clear_noindex_header', 999 );
add_action( 'send_headers', 'rvblog_feed_clear_noindex_header', 999 );

// Yoast filter if present.
add_filter(
	'wpseo_robots_array',
	static function ( $robots ) {
		if ( rvblog_is_indexable_content_feed() && is_array( $robots ) ) {
			$robots['index']  = 'index';
			$robots['follow'] = 'follow';
			unset( $robots['noindex'], $robots['nofollow'] );
		}
		return $robots;
	},
	999
);

add_filter(
	'wpseo_robots',
	static function ( $robots ) {
		if ( rvblog_is_indexable_content_feed() ) {
			return 'index, follow';
		}
		return $robots;
	},
	999
);
