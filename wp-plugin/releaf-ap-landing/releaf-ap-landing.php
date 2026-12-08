<?php
/**
 * Plugin Name:       Re-Leaf Andhra Pradesh Bioseptic Landing
 * Description:       Andhra Pradesh bioseptic tank project-enquiry landing page for the existing Re-Leaf WordPress site. Adds the [releaf_ap_landing] shortcode, page-scoped assets, a secure enquiry form that stores leads privately in WordPress, and a hook for the existing CRM pipeline.
 * Version:           0.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Arbaneo Solutions
 * License:           GPL-2.0-or-later
 * Text Domain:       releaf-ap
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

define( 'RELEAF_AP_VERSION', '0.1.0' );
define( 'RELEAF_AP_FILE', __FILE__ );
define( 'RELEAF_AP_DIR', plugin_dir_path( __FILE__ ) );
define( 'RELEAF_AP_URL', plugin_dir_url( __FILE__ ) );
define( 'RELEAF_AP_SLUG', 'bioseptic-tanks-andhra-pradesh' );

require_once RELEAF_AP_DIR . 'includes/options.php';
require_once RELEAF_AP_DIR . 'includes/fields.php';
require_once RELEAF_AP_DIR . 'includes/leads.php';
require_once RELEAF_AP_DIR . 'includes/rest.php';
require_once RELEAF_AP_DIR . 'includes/frontend.php';
require_once RELEAF_AP_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, 'releaf_ap_activate' );

/**
 * On activation: register the lead post type and create the AP page as an
 * unpublished DRAFT, but only if no page with that slug already exists
 * (in any status). Never creates duplicates and never publishes.
 */
function releaf_ap_activate() {
	releaf_ap_register_lead_type();

	$existing = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => RELEAF_AP_SLUG,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing ) ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => 'Bio Septic Tanks in Andhra Pradesh',
				'post_name'    => RELEAF_AP_SLUG,
				'post_content' => "<!-- wp:shortcode -->\n[releaf_ap_landing]\n<!-- /wp:shortcode -->",
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'releaf-ap-full-width' );
			update_option( 'releaf_ap_page_id', (int) $page_id, false );
		}
	} else {
		update_option( 'releaf_ap_page_id', (int) $existing[0], false );
	}

	flush_rewrite_rules();
}
