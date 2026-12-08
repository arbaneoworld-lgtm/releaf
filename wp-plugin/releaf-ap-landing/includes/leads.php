<?php
/**
 * Lead storage. Leads are saved as a private, non-public post type visible
 * only to administrators, then handed to the existing CRM via an action hook.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

/** Register the private lead post type. */
function releaf_ap_register_lead_type() {
	register_post_type(
		'releaf_ap_lead',
		array(
			'labels'              => array(
				'name'          => 'AP Enquiries',
				'singular_name' => 'AP Enquiry',
				'menu_name'     => 'AP Enquiries',
				'all_items'     => 'All AP enquiries',
				'edit_item'     => 'View AP enquiry',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts'       => 'do_not_allow',
				'edit_post'          => 'manage_options',
				'read_post'          => 'manage_options',
				'delete_post'        => 'manage_options',
				'edit_posts'         => 'manage_options',
				'edit_others_posts'  => 'manage_options',
				'delete_posts'       => 'manage_options',
				'publish_posts'      => 'manage_options',
				'read_private_posts' => 'manage_options',
			),
			'map_meta_cap'        => false,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
add_action( 'init', 'releaf_ap_register_lead_type' );

/**
 * Persist a validated lead.
 *
 * @param array $data Validated data from releaf_ap_validate().
 * @param array $ctx  Extra server context (page_id, page_url).
 * @return int|WP_Error Lead ID.
 */
function releaf_ap_store_lead( array $data, array $ctx ) {
	$choices = releaf_ap_choices();
	$title   = sprintf(
		'%s · %s · %s',
		$data['name'],
		$data['location'],
		isset( $choices['capacity'][ $data['capacity'] ] ) ? $choices['capacity'][ $data['capacity'] ] : ''
	);

	$lead_id = wp_insert_post(
		array(
			'post_type'   => 'releaf_ap_lead',
			'post_status' => 'private',
			'post_title'  => $title,
		),
		true
	);
	if ( is_wp_error( $lead_id ) ) {
		return $lead_id;
	}

	foreach ( $data as $k => $v ) {
		update_post_meta( $lead_id, '_rl_' . $k, $v );
	}
	update_post_meta( $lead_id, '_rl_page_id', (int) $ctx['page_id'] );
	update_post_meta( $lead_id, '_rl_page_url', esc_url_raw( $ctx['page_url'] ) );
	update_post_meta( $lead_id, '_rl_submitted_gmt', gmdate( 'c' ) );

	return (int) $lead_id;
}

/**
 * Build the lead payload handed to CRM integrations, with human labels.
 *
 * @param int $lead_id Lead ID.
 * @return array
 */
function releaf_ap_lead_payload( $lead_id ) {
	$choices = releaf_ap_choices();
	$keys    = array_merge(
		array( 'name', 'mobile', 'company', 'location', 'project_type', 'capacity', 'timeline', 'notes', 'consent', 'target_state', 'landing_page', 'product_interest', 'lead_category', 'page_id', 'page_url', 'submitted_gmt' ),
		releaf_ap_attribution_keys()
	);
	$out     = array( 'lead_id' => (int) $lead_id );
	foreach ( $keys as $k ) {
		$out[ $k ] = get_post_meta( $lead_id, '_rl_' . $k, true );
	}
	foreach ( array( 'project_type', 'timeline' ) as $k ) {
		$out[ $k . '_label' ] = isset( $choices[ $k ][ $out[ $k ] ] ) ? $choices[ $k ][ $out[ $k ] ] : '';
	}
	// Explicitly labelled as requested, not supplied.
	$out['capacity_requested'] = isset( $choices['capacity'][ $out['capacity'] ] ) ? $choices['capacity'][ $out['capacity'] ] : '';
	return $out;
}

/**
 * Email the sales inbox. A mail failure does not lose the lead (it is
 * already stored); it is logged on the lead for follow-up.
 *
 * @param int $lead_id Lead ID.
 */
function releaf_ap_notify( $lead_id ) {
	$to = releaf_ap_opt( 'notify_email' );
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	$p     = releaf_ap_lead_payload( $lead_id );
	$lines = array(
		'New Andhra Pradesh bioseptic tank project enquiry',
		'',
		'Name: ' . $p['name'],
		'Mobile: ' . $p['mobile'],
		'Company: ' . $p['company'],
		'Project city / pin: ' . $p['location'],
		'Project type: ' . $p['project_type_label'],
		'Capacity REQUESTED by customer: ' . $p['capacity_requested'],
		'Timeline: ' . $p['timeline_label'],
		'Notes: ' . $p['notes'],
		'',
		'Target state: ' . $p['target_state'] . ' | Product interest: ' . $p['product_interest'],
		'Page: ' . $p['page_url'],
		'UTM: ' . implode( ' / ', array_filter( array( $p['utm_source'], $p['utm_medium'], $p['utm_campaign'], $p['utm_content'], $p['utm_term'] ) ) ),
		'gclid: ' . $p['gclid'] . ' | fbclid: ' . $p['fbclid'],
		'',
		'View in WordPress: ' . admin_url( 'post.php?post=' . (int) $lead_id . '&action=edit' ),
	);
	$sent  = wp_mail( $to, 'AP bioseptic enquiry: ' . $p['location'] . ' (' . $p['capacity_requested'] . ')', implode( "\n", $lines ) );
	update_post_meta( $lead_id, '_rl_mail_status', $sent ? 'sent' : 'failed' );
}
