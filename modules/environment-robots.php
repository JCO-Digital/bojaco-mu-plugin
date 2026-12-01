<?php
/**
 * Environment Robots.
 *
 * Keeps non-production sites out of search engines. When the environment type
 * changes, "Search engine visibility" (blog_public) is turned on for production
 * and off everywhere else. It only acts on a change, so the setting can still be
 * changed by hand afterwards.
 *
 * Compatible with jcore-ydin's Environment handler: it uses the same
 * `last_known_environment` option and `environment_changed` action, and steps
 * aside entirely when ydin is present.
 *
 * @package BojacoMUPlugin
 */

// jcore-ydin does the same thing (and more), so let it handle it.
if ( class_exists( '\Jcore\Ydin\Environment\Environment' ) ) {
	return;
}

add_action(
	'environment_changed',
	function ( $new_environment ) {
		update_option( 'blog_public', 'production' === $new_environment ? '1' : '0' );
	}
);

add_action(
	'init',
	function () {
		// Ydin may have been loaded after this file was included.
		if ( class_exists( '\Jcore\Ydin\Environment\Environment' ) ) {
			return;
		}

		$current    = wp_get_environment_type();
		$last_known = get_option( 'last_known_environment', 'unknown' );

		if ( $last_known === $current ) {
			return;
		}

		// Store first, so a concurrent request or ydin doesn't fire the change twice.
		update_option( 'last_known_environment', $current );

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( sprintf( 'Environment changed from %s to %s.', $last_known, $current ) );

		do_action( 'environment_changed', $current, $last_known );
	}
);
