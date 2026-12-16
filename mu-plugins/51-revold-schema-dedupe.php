<?php
/**
 * Plugin Name: REVOLD Schema Article Dedupe
 * Description: Keep a single Article/NewsArticle node in Yoast schema graph; align dateModified >= datePublished; suppress GN Publisher dual schema (reinforces MU-17).
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) {
	exit;
}

add_action('wp', function () {
	if (is_admin() || !is_singular('post')) {
		return;
	}
	if (function_exists('gnpub_output_schema_markup_on_posts')) {
		remove_action('wp', 'gnpub_output_schema_markup_on_posts', 999);
	}
}, 997);

/**
 * @param array<int,mixed> $graph
 * @return array<int,mixed>
 */
function rvblog_schema_dedupe_articles($graph) {
	if (!is_array($graph) || !is_singular('post')) {
		return $graph;
	}

	$article_types = array('Article', 'NewsArticle', 'BlogPosting', 'TechArticle', 'AnalysisNewsArticle', 'OpinionNewsArticle');
	$keep_index = null;
	$drop = array();

	foreach ($graph as $i => $piece) {
		if (!is_array($piece) || !isset($piece['@type'])) {
			continue;
		}
		$types = (array) $piece['@type'];
		if (!array_intersect($types, $article_types)) {
			continue;
		}
		if ($keep_index === null) {
			$keep_index = $i;
			continue;
		}
		// Prefer NewsArticle over Article if a later node is more specific.
		$keep_types = (array) $graph[$keep_index]['@type'];
		$cur_is_news = in_array('NewsArticle', $types, true) || in_array('AnalysisNewsArticle', $types, true) || in_array('OpinionNewsArticle', $types, true);
		$keep_is_news = in_array('NewsArticle', $keep_types, true) || in_array('AnalysisNewsArticle', $keep_types, true) || in_array('OpinionNewsArticle', $keep_types, true);
		if ($cur_is_news && !$keep_is_news) {
			$drop[] = $keep_index;
			$keep_index = $i;
		} else {
			$drop[] = $i;
		}
	}

	foreach ($drop as $i) {
		unset($graph[$i]);
	}
	$graph = array_values($graph);

	// Align dates on remaining article node.
	$post = get_queried_object();
	if (!$post instanceof WP_Post) {
		return $graph;
	}
	$published = get_post_time('c', true, $post);
	$modified = get_post_modified_time('c', true, $post);
	if (is_string($published) && is_string($modified) && strtotime($modified) < strtotime($published)) {
		$modified = $published;
	}

	$type = strtolower(trim((string) get_post_meta($post->ID, '_revold_editorial_type', true)));
	$want = in_array($type, array('news', 'tracker'), true) ? 'NewsArticle' : 'Article';

	foreach ($graph as $i => $piece) {
		if (!is_array($piece) || !isset($piece['@type'])) {
			continue;
		}
		$types = (array) $piece['@type'];
		if (!array_intersect($types, $article_types)) {
			continue;
		}
		if ($type !== '') {
			$graph[$i]['@type'] = $want;
		}
		if ($published) {
			$graph[$i]['datePublished'] = $published;
		}
		if ($modified) {
			$graph[$i]['dateModified'] = $modified;
		}
		$headline = get_the_title($post);
		if (is_string($headline) && $headline !== '') {
			$graph[$i]['headline'] = wp_strip_all_tags($headline);
		}
		break;
	}

	return $graph;
}
add_filter('wpseo_schema_graph', 'rvblog_schema_dedupe_articles', 200);

/**
 * Kill SmartCrawl duplicate JSON-LD when Yoast owns schema.
 *
 * @param array<int,mixed> $data
 * @return array<int,mixed>
 */
function rvblog_kill_smartcrawl_schema($data) {
	return array();
}
add_filter('wds_schema_printer_schema_data', 'rvblog_kill_smartcrawl_schema', 10, 1);

/**
 * Unhook SmartCrawl schema printer from wp_head (belt-and-suspenders vs disable-schema option).
 */
function rvblog_unhook_smartcrawl_schema_printer() {
	$class = '\\SmartCrawl\\Schema\\Printer';
	if (!class_exists($class)) {
		return;
	}
	$printer = null;
	if (is_callable(array($class, 'get'))) {
		$printer = call_user_func(array($class, 'get'));
	} elseif (is_callable(array($class, 'get_instance'))) {
		$printer = call_user_func(array($class, 'get_instance'));
	}
	if (!is_object($printer)) {
		// Fallback: strip any callback on wp_head that looks like SmartCrawl schema printer.
		global $wp_filter;
		if (empty($wp_filter['wp_head'])) {
			return;
		}
		foreach ($wp_filter['wp_head']->callbacks as $priority => $callbacks) {
			foreach ($callbacks as $cb) {
				$fn = $cb['function'] ?? null;
				if (!is_array($fn) || !is_object($fn[0] ?? null)) {
					continue;
				}
				if (stripos(get_class($fn[0]), 'Schema\\Printer') === false && stripos(get_class($fn[0]), 'Schema_Printer') === false) {
					continue;
				}
				remove_action('wp_head', $fn, (int) $priority);
			}
		}
		return;
	}
	remove_action('wp_head', array($printer, 'dispatch_schema_injection'), 50);
	remove_action('smartcrawl_head_after_output', array($printer, 'dispatch_schema_injection'));
}
add_action('wp', 'rvblog_unhook_smartcrawl_schema_printer', 0);
add_action('template_redirect', 'rvblog_unhook_smartcrawl_schema_printer', 0);
add_action('wp_head', 'rvblog_unhook_smartcrawl_schema_printer', 0);