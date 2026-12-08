<?php
/**
 * Settings: every client-dependent value lives here so nothing is hard-coded
 * as "verified". Empty URL settings hide the related link instead of
 * inventing a destination.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default settings. Values marked "verify" must be confirmed by Re-Leaf.
 */
function releaf_ap_defaults() {
	return array(
		// Phone from the master prompt. Verify with the Re-Leaf sales team before launch.
		'phone'           => '+918075954048',
		'phone_display'   => '+91 8075954048',
		'whatsapp'        => '918075954048',
		'whatsapp_text'   => 'Hello Re-Leaf, I have a bioseptic tank project enquiry in Andhra Pradesh. Please contact me.',
		// Left empty on purpose: discover the real permalinks on the live site.
		'privacy_url'     => '',
		'product_url'     => '',
		'stp_url'         => '',
		'proof_image_id'  => 0,
		'proof_caption'   => '',
		'notify_email'    => '',
		'sticky_bar'      => 1,
		'noindex'         => 1,
		'rate_limit'      => 5,
	);
}

/**
 * Get merged settings.
 *
 * @param string|null $key Optional single key.
 * @return mixed
 */
function releaf_ap_opt( $key = null ) {
	$opts = wp_parse_args( (array) get_option( 'releaf_ap_settings', array() ), releaf_ap_defaults() );
	if ( null === $key ) {
		return $opts;
	}
	return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
}

/**
 * Sanitize settings on save.
 *
 * @param array $in Raw input.
 * @return array
 */
function releaf_ap_sanitize_settings( $in ) {
	$d   = releaf_ap_defaults();
	$in  = is_array( $in ) ? $in : array();
	$out = array();

	$out['phone']         = preg_replace( '/[^0-9+]/', '', isset( $in['phone'] ) ? $in['phone'] : $d['phone'] );
	$out['phone_display'] = sanitize_text_field( isset( $in['phone_display'] ) ? $in['phone_display'] : $d['phone_display'] );
	$out['whatsapp']      = preg_replace( '/[^0-9]/', '', isset( $in['whatsapp'] ) ? $in['whatsapp'] : $d['whatsapp'] );
	$out['whatsapp_text'] = sanitize_text_field( isset( $in['whatsapp_text'] ) ? $in['whatsapp_text'] : $d['whatsapp_text'] );

	foreach ( array( 'privacy_url', 'product_url', 'stp_url' ) as $k ) {
		$out[ $k ] = isset( $in[ $k ] ) ? esc_url_raw( trim( $in[ $k ] ), array( 'http', 'https' ) ) : '';
	}

	$out['proof_image_id'] = isset( $in['proof_image_id'] ) ? absint( $in['proof_image_id'] ) : 0;
	$out['proof_caption']  = sanitize_text_field( isset( $in['proof_caption'] ) ? $in['proof_caption'] : '' );
	$out['notify_email']   = sanitize_email( isset( $in['notify_email'] ) ? $in['notify_email'] : '' );
	$out['sticky_bar']     = empty( $in['sticky_bar'] ) ? 0 : 1;
	$out['noindex']        = empty( $in['noindex'] ) ? 0 : 1;
	$out['rate_limit']     = max( 1, min( 50, absint( isset( $in['rate_limit'] ) ? $in['rate_limit'] : $d['rate_limit'] ) ) );

	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'releaf_ap',
			'releaf_ap_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'releaf_ap_sanitize_settings',
				'default'           => releaf_ap_defaults(),
			)
		);
	}
);
