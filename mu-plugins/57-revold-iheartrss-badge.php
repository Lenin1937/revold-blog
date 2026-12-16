<?php
/**
 * Plugin Name: REVOLD iHeartRSS reciprocal link
 * Description: Footer link required by iheartrss.com directory listing (consent via homepage link-back).
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rvblog_iheartrss_footer_link() {
	if ( is_admin() ) {
		return;
	}
	echo '<p class="rvblog-iheartrss" style="text-align:center;font-size:12px;opacity:.7;margin:1rem 0;"><a href="https://iheartrss.com/" rel="noopener">Listed on iHeartRSS</a></p>' . "\n";
}
add_action( 'wp_footer', 'rvblog_iheartrss_footer_link', 99 );
