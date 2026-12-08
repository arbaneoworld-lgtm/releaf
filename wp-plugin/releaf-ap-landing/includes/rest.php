<?php
/**
 * REST endpoints (WordPress's own REST API on this site; no external
 * endpoints are invented):
 *   GET  /wp-json/releaf-ap/v1/token    fresh nonce + signed timestamp (uncached)
 *   POST /wp-json/releaf-ap/v1/enquiry  validated, rate-limited lead submission
 *
 * The token is fetched at form interaction time so full-page caching of the
 * landing page keeps working without serving stale nonces.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'releaf-ap/v1',
			'/token',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => 'releaf_ap_rest_token',
			)
		);
		register_rest_route(
			'releaf-ap/v1',
			'/enquiry',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'releaf_ap_rest_enquiry',
			)
		);
	}
);

/** Sign a timestamp so the time-trap cannot be forged client-side. */
function releaf_ap_sign_ts( $ts ) {
	return $ts . '.' . substr( wp_hash( 'releaf_ap_ts|' . $ts, 'nonce' ), 0, 20 );
}

/** Return the issue time of a signed token, or 0 if invalid. */
function releaf_ap_verify_ts( $token ) {
	$parts = explode( '.', (string) $token );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return 0;
	}
	return hash_equals( releaf_ap_sign_ts( $parts[0] ), (string) $token ) ? (int) $parts[0] : 0;
}

/** Anonymised client key for rate limiting (no raw IP stored). */
function releaf_ap_client_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'releaf_ap_rl_' . substr( wp_hash( 'rl|' . $ip ), 0, 24 );
}

/** Uncached response helper. */
function releaf_ap_response( $body, $status ) {
	$r = new WP_REST_Response( $body, $status );
	$r->header( 'Cache-Control', 'no-store, max-age=0' );
	return $r;
}

/** GET token. */
function releaf_ap_rest_token() {
	return releaf_ap_response(
		array(
			'nonce' => wp_create_nonce( 'releaf_ap_enquiry' ),
			'ts'    => releaf_ap_sign_ts( time() ),
		),
		200
	);
}

/**
 * POST enquiry.
 *
 * @param WP_REST_Request $req Request.
 * @return WP_REST_Response
 */
function releaf_ap_rest_enquiry( WP_REST_Request $req ) {
	$p = $req->get_params();

	// CSRF / origin protection.
	$nonce = isset( $p['_rl_nonce'] ) ? (string) $p['_rl_nonce'] : '';
	if ( ! wp_verify_nonce( $nonce, 'releaf_ap_enquiry' ) ) {
		return releaf_ap_response( array( 'code' => 'expired', 'message' => 'Your session expired. Please submit again.' ), 403 );
	}

	// Honeypot: real users never fill this hidden field. Respond like a
	// generic failure (not a fake success) so no lead is claimed.
	if ( ! empty( $p['website'] ) ) {
		return releaf_ap_response( array( 'code' => 'rejected', 'message' => 'Your enquiry could not be accepted. Please call or WhatsApp us instead.' ), 400 );
	}

	// Time trap: forms completed in under 3 seconds are almost always bots.
	$issued = releaf_ap_verify_ts( isset( $p['_rl_ts'] ) ? $p['_rl_ts'] : '' );
	if ( ! $issued || ( time() - $issued ) < 3 ) {
		return releaf_ap_response( array( 'code' => 'too_fast', 'message' => 'Please take a moment to check your details and submit again.' ), 400 );
	}

	// Rate limit per anonymised client per hour.
	$key   = releaf_ap_client_key();
	$count = (int) get_transient( $key );
	if ( $count >= (int) releaf_ap_opt( 'rate_limit' ) ) {
		return releaf_ap_response( array( 'code' => 'rate_limited', 'message' => 'Too many enquiries from this connection. Please try again later, or call or WhatsApp us.' ), 429 );
	}

	$v = releaf_ap_validate( $p );
	if ( ! empty( $v['errors'] ) ) {
		return releaf_ap_response( array( 'code' => 'invalid', 'message' => 'Please correct the highlighted fields.', 'errors' => $v['errors'] ), 422 );
	}

	$page_id = (int) get_option( 'releaf_ap_page_id' );
	$lead_id = releaf_ap_store_lead(
		$v['data'],
		array(
			'page_id'  => $page_id,
			'page_url' => $page_id ? get_permalink( $page_id ) : '',
		)
	);
	if ( is_wp_error( $lead_id ) ) {
		return releaf_ap_response( array( 'code' => 'server', 'message' => 'We could not save your enquiry. Please try again, or call or WhatsApp us.' ), 500 );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	releaf_ap_notify( $lead_id );

	/**
	 * Fires after an AP enquiry is stored. Connect the existing approved CRM
	 * pipeline here (e.g. in a small mu-plugin) — see docs/CRM-INTEGRATION.md.
	 *
	 * @param int   $lead_id Lead post ID.
	 * @param array $payload Lead payload incl. attribution.
	 */
	do_action( 'releaf_ap_lead_created', $lead_id, releaf_ap_lead_payload( $lead_id ) );

	return releaf_ap_response(
		array(
			'code'    => 'ok',
			'message' => 'Thank you. Your project enquiry has been received. The Re-Leaf team will review it and contact you on the number provided.',
		),
		201
	);
}
