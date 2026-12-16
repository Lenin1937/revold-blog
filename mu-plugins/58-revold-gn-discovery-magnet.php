<?php
/**
 * Plugin Name: REVOLD Google News Discovery Magnet
 * Description: Technical signals for post–Publisher-Center Google News auto-discovery (site name, favicon preference, NewsArticle enrichment, sitemap ping). Does not invent news content.
 * Version: 1.0.0
 *
 * Context: https://support.google.com/news/publisher-center/answer/15898024
 * Ranking still depends on relevance, prominence, authoritativeness, freshness, location, language.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preferred public brand string (must match visible homepage branding).
 */
function rvblog_magnet_site_name() {
	return 'Revold Blog';
}

/**
 * Stable same-host favicon (>=48px square recommended by Google).
 */
function rvblog_magnet_favicon_url() {
	return home_url( '/wp-content/uploads/2025/04/cropped-logo-main-green--192x192.png' );
}

/**
 * Homepage WebSite name + alternateName for Google Search / News branding.
 *
 * @param array<int,mixed> $graph Schema graph.
 * @return array<int,mixed>
 */
function rvblog_magnet_website_schema( $graph ) {
	if ( ! is_array( $graph ) || ! is_front_page() ) {
		return $graph;
	}
	$name = rvblog_magnet_site_name();
	foreach ( $graph as $i => $piece ) {
		if ( ! is_array( $piece ) || ! isset( $piece['@type'] ) ) {
			continue;
		}
		$types = (array) $piece['@type'];
		if ( ! in_array( 'WebSite', $types, true ) ) {
			continue;
		}
		$graph[ $i ]['name'] = $name;
		$graph[ $i ]['alternateName'] = array( 'REVOLD BLOG', 'blog.revold.us' );
		$graph[ $i ]['url'] = home_url( '/' );
		break;
	}
	return $graph;
}
add_filter( 'wpseo_schema_graph', 'rvblog_magnet_website_schema', 210 );

/**
 * Enrich NewsArticle nodes for news|tracker posts (free access + publisher logo).
 *
 * @param array<int,mixed> $graph Schema graph.
 * @return array<int,mixed>
 */
function rvblog_magnet_newsarticle_enrich( $graph ) {
	if ( ! is_array( $graph ) || ! is_singular( 'post' ) ) {
		return $graph;
	}
	$post_id = get_queried_object_id();
	$type    = strtolower( trim( (string) get_post_meta( $post_id, '_revold_editorial_type', true ) ) );
	if ( ! in_array( $type, array( 'news', 'tracker' ), true ) ) {
		return $graph;
	}

	$logo = rvblog_magnet_favicon_url();
	foreach ( $graph as $i => $piece ) {
		if ( ! is_array( $piece ) || ! isset( $piece['@type'] ) ) {
			continue;
		}
		$types = (array) $piece['@type'];
		$is_news = in_array( 'NewsArticle', $types, true )
			|| in_array( 'AnalysisNewsArticle', $types, true )
			|| in_array( 'OpinionNewsArticle', $types, true );
		if ( ! $is_news ) {
			continue;
		}
		$graph[ $i ]['isAccessibleForFree'] = true;
		$graph[ $i ]['inLanguage']          = 'en-US';
		if ( empty( $piece['publisher'] ) || ! is_array( $piece['publisher'] ) ) {
			$graph[ $i ]['publisher'] = array(
				'@type' => 'Organization',
				'name'  => rvblog_magnet_site_name(),
				'logo'  => array(
					'@type' => 'ImageObject',
					'url'   => $logo,
				),
			);
		} elseif ( empty( $piece['publisher']['logo'] ) ) {
			$graph[ $i ]['publisher']['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $logo,
			);
		}
		break;
	}
	return $graph;
}
add_filter( 'wpseo_schema_graph', 'rvblog_magnet_newsarticle_enrich', 220 );

/**
 * Prefer one clear same-host favicon early in <head> (Google: one favicon per hostname).
 */
function rvblog_magnet_favicon_link() {
	$url = esc_url( rvblog_magnet_favicon_url() );
	echo '<link rel="icon" href="' . $url . '" sizes="192x192" type="image/png" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . $url . '" />' . "\n";
}
add_action( 'wp_head', 'rvblog_magnet_favicon_link', 1 );

/**
 * Ping Google's sitemap endpoint when a news|tracker post is published (best-effort).
 *
 * @param int $post_id Post ID.
 */
function rvblog_magnet_ping_news_sitemap( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( get_post_status( $post_id ) !== 'publish' || get_post_type( $post_id ) !== 'post' ) {
		return;
	}
	$type = strtolower( trim( (string) get_post_meta( $post_id, '_revold_editorial_type', true ) ) );
	if ( ! in_array( $type, array( 'news', 'tracker' ), true ) ) {
		return;
	}
	$sitemap = home_url( '/gn_sitemap.xml/' );
	wp_remote_get(
		'https://www.google.com/ping?sitemap=' . rawurlencode( $sitemap ),
		array(
			'timeout'  => 5,
			'blocking' => false,
		)
	);
}
add_action( 'publish_post', 'rvblog_magnet_ping_news_sitemap', 30 );

/**
 * Admin notice: Google News no longer consumes PC RSS — need type=news + freshness.
 */
function rvblog_magnet_admin_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || $screen->base !== 'post' || $screen->post_type !== 'post' ) {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>Google News magnet:</strong> Publisher Center RSS is retired (Mar 2025). Algorithms pick content by freshness + authority. Set Editorial Type to <code>News</code> or <code>Tracker</code> for timely stories so they enter <code>/gn_sitemap.xml</code> as NewsArticle. Guides stay <code>Explainer</code>.</p></div>';
}
add_action( 'admin_notices', 'rvblog_magnet_admin_notice' );
