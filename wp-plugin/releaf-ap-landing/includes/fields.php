<?php
/**
 * Form field definitions and server-side validation (single source of truth
 * for the template, the REST handler and the admin lead view).
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Dropdown choices. Keys are stored; labels are shown.
 * Capacity values are CUSTOMER REQUIREMENTS, not a product catalogue.
 */
function releaf_ap_choices() {
	return array(
		'project_type' => array(
			'apartments'  => 'Apartments / housing',
			'hospitality' => 'Hotel / resort / hostel',
			'institution' => 'Hospital / educational',
			'commercial'  => 'Commercial / office',
			'industrial'  => 'Industrial staff facility',
			'other'       => 'Other / unsure',
		),
		'capacity'     => array(
			'lt5k'     => 'Below 5,000 L',
			'5k-10k'   => '5,000–9,999 L',
			'10k-20k'  => '10,000–19,999 L',
			'20k-30k'  => '20,000–30,000 L',
			'30k-50k'  => '30,001–50,000 L',
			'gt50k'    => 'Above 50,000 L',
			'not-sure' => 'Not sure yet',
		),
		'timeline'     => array(
			'not-decided' => 'Not decided',
			'30d'         => 'Within 30 days',
			'1-3m'        => '1–3 months',
			'3-6m'        => '3–6 months',
			'later'       => 'Later / planning',
		),
	);
}

/** Attribution keys accepted from the hidden fields. */
function releaf_ap_attribution_keys() {
	return array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'landing_url', 'referrer' );
}

/**
 * Normalise and validate a phone number.
 * Accepts Indian mobiles (10 digits starting 6-9, optional 0 / 91 / +91 prefix)
 * and international numbers in +E.164 form (8-15 digits).
 *
 * @param string $raw Raw input.
 * @return string|false Normalised +E.164 number, or false.
 */
function releaf_ap_normalise_phone( $raw ) {
	$s = preg_replace( '/[\s\-().]/', '', (string) $raw );
	if ( '' === $s || ! preg_match( '/^\+?[0-9]+$/', $s ) ) {
		return false;
	}
	$digits = ltrim( $s, '+' );
	$plus   = 0 === strpos( $s, '+' );

	if ( ! $plus ) {
		if ( preg_match( '/^0?([6-9][0-9]{9})$/', $digits, $m ) ) {
			return '+91' . $m[1];
		}
		if ( preg_match( '/^91([6-9][0-9]{9})$/', $digits, $m ) ) {
			return '+91' . $m[1];
		}
		if ( 0 === strpos( $digits, '00' ) ) {
			$digits = substr( $digits, 2 );
			$plus   = true;
		} else {
			return false;
		}
	}
	if ( 0 === strpos( $digits, '91' ) ) {
		return preg_match( '/^91[6-9][0-9]{9}$/', $digits ) ? '+' . $digits : false;
	}
	return preg_match( '/^[1-9][0-9]{7,14}$/', $digits ) ? '+' . $digits : false;
}

/**
 * Validate a submission.
 *
 * @param array $in Raw request params.
 * @return array{data: array, errors: array}
 */
function releaf_ap_validate( array $in ) {
	$choices = releaf_ap_choices();
	$errors  = array();
	$data    = array();

	$str = function ( $k, $max ) use ( $in ) {
		$v = isset( $in[ $k ] ) && is_scalar( $in[ $k ] ) ? (string) $in[ $k ] : '';
		$v = sanitize_text_field( $v );
		return function_exists( 'mb_substr' ) ? mb_substr( $v, 0, $max ) : substr( $v, 0, $max );
	};

	$data['name'] = $str( 'name', 120 );
	if ( strlen( $data['name'] ) < 2 ) {
		$errors['name'] = 'Please enter your name.';
	}

	$phone = releaf_ap_normalise_phone( isset( $in['mobile'] ) ? $in['mobile'] : '' );
	if ( ! $phone ) {
		$errors['mobile'] = 'Please enter a valid mobile number, e.g. 98765 43210 or +91 98765 43210.';
	}
	$data['mobile'] = $phone ? $phone : '';

	$data['company']  = $str( 'company', 160 );
	$data['location'] = $str( 'location', 160 );
	if ( strlen( $data['location'] ) < 3 ) {
		$errors['location'] = 'Please enter the project city or pin code.';
	}

	foreach ( array( 'project_type', 'capacity', 'timeline' ) as $k ) {
		$v = $str( $k, 40 );
		if ( '' !== $v && ! isset( $choices[ $k ][ $v ] ) ) {
			$v = '';
		}
		$data[ $k ] = $v;
	}
	if ( '' === $data['project_type'] ) {
		$errors['project_type'] = 'Please choose a project type.';
	}
	if ( '' === $data['capacity'] ) {
		$errors['capacity'] = 'Please choose the required capacity (or “Not sure yet”).';
	}

	$notes         = isset( $in['notes'] ) && is_scalar( $in['notes'] ) ? sanitize_textarea_field( (string) $in['notes'] ) : '';
	$data['notes'] = function_exists( 'mb_substr' ) ? mb_substr( $notes, 0, 2000 ) : substr( $notes, 0, 2000 );

	$consent = isset( $in['consent'] ) ? $in['consent'] : '';
	if ( ! in_array( $consent, array( '1', 1, true, 'on', 'yes' ), true ) ) {
		$errors['consent'] = 'Please agree to be contacted so we can respond to your enquiry.';
	}
	$data['consent'] = empty( $errors['consent'] ) ? 1 : 0;

	foreach ( releaf_ap_attribution_keys() as $k ) {
		$v = $str( $k, 500 );
		if ( in_array( $k, array( 'landing_url', 'referrer' ), true ) ) {
			$v = esc_url_raw( $v, array( 'http', 'https' ) );
		}
		$data[ $k ] = $v;
	}

	// Fixed attribution, set server-side (never trusted from the client).
	$data['target_state']     = 'Andhra Pradesh';
	$data['landing_page']     = RELEAF_AP_SLUG;
	$data['product_interest'] = 'Bioseptic Tank';
	$data['lead_category']    = 'project_enquiry';

	return array(
		'data'   => $data,
		'errors' => $errors,
	);
}
