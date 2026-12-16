<?php
/**
 * Excludes the "Commercial Board" category (term_id 1669) from the GN Publisher
 * Google News / Flipboard / Yandex Turbo feeds only. Posts remain fully visible
 * on the normal site, in the main RSS feed, and in their own category archive.
 * Added 2026-08-25 at user request: 2 local-business advertorial posts
 * (Mike's Barber Shop, Seaview Pharmacy) must not be distributed via the
 * verified Google News feed / gn_sitemap.xml.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'pre_get_posts', function( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_feed() ) {
        return;
    }
    $feed = $query->get( 'feed' );
    if ( ! in_array( $feed, array( 'gn', 'flipboard', 'gnturbo' ), true ) ) {
        return;
    }
    $excluded_cat = array( 1669 ); // Commercial Board
    $current = (array) $query->get( 'category__not_in' );
    $query->set( 'category__not_in', array_merge( $current, $excluded_cat ) );
}, 20 );
