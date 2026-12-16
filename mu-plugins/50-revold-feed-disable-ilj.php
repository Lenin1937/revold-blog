<?php
/**
 * Plugin Name: REVOLD Disable Internal Link Juicer Injection
 * Description: Removes Internal Link Juicer keyword auto-linking on the public frontend (HTML + RSS/GN feeds). Keeps ILJ admin/index intact. Protects Google News / Search quality.
 * Version: 1.1.0
 */
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Whether the current request should skip ILJ link injection.
 */
function rvblog_should_disable_ilj_linkbuilding() {
	if (is_admin()) {
		return false;
	}
	if (defined('WP_CLI') && WP_CLI) {
		return false;
	}
	if (function_exists('wp_doing_cron') && wp_doing_cron()) {
		return false;
	}
	return true;
}

/**
 * Remove Link Juicer the_content callbacks (class contains LinkBuilding).
 */
function rvblog_disable_ilj_linkbuilding() {
	if (!rvblog_should_disable_ilj_linkbuilding()) {
		return;
	}

	global $wp_filter;
	if (empty($wp_filter['the_content']) || !isset($wp_filter['the_content']->callbacks)) {
		return;
	}

	foreach ($wp_filter['the_content']->callbacks as $priority => $callbacks) {
		foreach ($callbacks as $callback) {
			$fn = $callback['function'] ?? null;
			if (!is_array($fn) || !is_object($fn[0] ?? null)) {
				continue;
			}
			$class = get_class($fn[0]);
			if ($class === false) {
				continue;
			}
			if (stripos($class, 'LinkBuilding') === false) {
				continue;
			}
			remove_filter('the_content', $fn, (int) $priority);
		}
	}
}
add_action('wp', 'rvblog_disable_ilj_linkbuilding', 0);
add_action('template_redirect', 'rvblog_disable_ilj_linkbuilding', 0);

/**
 * Soft 301s for broken authorship URLs (transparency / News policy).
 */
function rvblog_authorship_redirects() {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	$path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
	$path = untrailingslashit(strtolower($path));
	$map = [
		'/about-the-author' => '/about-this-author/',
		'/authorship'       => '/about-this-author/',
		'/authors'          => '/about-this-author/',
	];
	if (!isset($map[$path])) {
		return;
	}
	wp_safe_redirect(home_url($map[$path]), 301);
	exit;
}
add_action('template_redirect', 'rvblog_authorship_redirects', 1);
