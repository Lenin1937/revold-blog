<?php
/**
 * Plugin Name: REVOLD GN Magnet Hardening
 * Description: Organization sameAs + homepage Latest News prominence hints for Google auto-discovery. Complements MU-58.
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strengthen Organization node used as publisher (sameAs, logo).
 *
 * @param array<int,mixed> $graph Schema graph.
 * @return array<int,mixed>
 */
function rvblog_magnet_org_hardening( $graph ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}
	$logo = home_url( '/wp-content/uploads/2025/04/cropped-logo-main-green--192x192.png' );
	$same = array(
		'https://blog.revold.us/',
		'https://revold.us/',
		'https://airriseinc.com/',
	);
	foreach ( $graph as $i => $piece ) {
		if ( ! is_array( $piece ) || ! isset( $piece['@type'] ) ) {
			continue;
		}
		$types = (array) $piece['@type'];
		if ( ! in_array( 'Organization', $types, true ) ) {
			continue;
		}
		// Prefer the publisher/org node that already carries the site brand.
		$name = isset( $piece['name'] ) ? (string) $piece['name'] : '';
		if ( $name !== '' && stripos( $name, 'revold' ) === false && stripos( $name, 'air rise' ) === false ) {
			continue;
		}
		if ( empty( $piece['logo'] ) ) {
			$graph[ $i ]['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $logo,
			);
		}
		$existing = array();
		if ( ! empty( $piece['sameAs'] ) ) {
			$existing = array_map( 'strval', (array) $piece['sameAs'] );
		}
		$graph[ $i ]['sameAs'] = array_values( array_unique( array_merge( $existing, $same ) ) );
	}
	return $graph;
}
add_filter( 'wpseo_schema_graph', 'rvblog_magnet_org_hardening', 230 );

/**
 * Expose latest news|tracker URLs in a machine-readable linkset on homepage head (discovery aid).
 */
function rvblog_magnet_news_link_headers() {
	if ( ! is_front_page() ) {
		return;
	}
	$q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'meta_query'          => array(
				array(
					'key'     => '_revold_editorial_type',
					'value'   => array( 'news', 'tracker' ),
					'compare' => 'IN',
				),
			),
		)
	);
	foreach ( $q->posts as $p ) {
		$url = get_permalink( $p );
		if ( $url ) {
			echo '<link rel="related" title="Latest news" href="' . esc_url( $url ) . '" />' . "\n";
		}
	}
	wp_reset_postdata();
}
add_action( 'wp_head', 'rvblog_magnet_news_link_headers', 4 );
