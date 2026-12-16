<?php
/**
 * Plugin Name: REVOLD WebSub Hub Links
 * Description: Announce PubSubHubbub/WebSub hub on RSS/Atom so aggregators can get instant updates (no signup).
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rvblog_websub_hub_url() {
	return 'https://pubsubhubbub.appspot.com/';
}

function rvblog_websub_print_hub_link() {
	$hub = esc_url( rvblog_websub_hub_url() );
	echo '<atom:link rel="hub" href="' . $hub . '" />' . "\n";
}
add_action( 'rss2_head', 'rvblog_websub_print_hub_link', 5 );
add_action( 'atom_head', 'rvblog_websub_print_hub_link', 5 );
add_action( 'rdf_header', 'rvblog_websub_print_hub_link', 5 );

/**
 * Ping the public Google WebSub hub after publish/update.
 *
 * @param int $post_id Post ID.
 */
function rvblog_websub_publish_ping( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( get_post_status( $post_id ) !== 'publish' || get_post_type( $post_id ) !== 'post' ) {
		return;
	}
	$feeds = array(
		home_url( '/feed/' ),
		home_url( '/feed/gn/' ),
	);
	$hub = rvblog_websub_hub_url();
	foreach ( $feeds as $feed_url ) {
		wp_remote_post(
			$hub,
			array(
				'timeout' => 8,
				'blocking' => false,
				'body'     => array(
					'hub.mode' => 'publish',
					'hub.url'  => $feed_url,
				),
			)
		);
	}
}
add_action( 'publish_post', 'rvblog_websub_publish_ping', 20 );
