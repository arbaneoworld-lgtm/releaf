<?php
/**
 * Admin: settings page, lead detail view, list columns and CSV export.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Re-Leaf AP Landing', 'Re-Leaf AP Landing', 'manage_options', 'releaf-ap', 'releaf_ap_settings_page' );
	}
);

/** Settings page. */
function releaf_ap_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o       = releaf_ap_opt();
	$page_id = (int) get_option( 'releaf_ap_page_id' );
	$field   = function ( $key, $label, $help = '', $type = 'text' ) use ( $o ) {
		printf(
			'<tr><th scope="row"><label for="rl-%1$s">%2$s</label></th><td><input class="regular-text" type="%5$s" id="rl-%1$s" name="releaf_ap_settings[%1$s]" value="%3$s"><p class="description">%4$s</p></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $o[ $key ] ),
			wp_kses_post( $help ),
			esc_attr( $type )
		);
	};
	?>
	<div class="wrap">
		<h1>Re-Leaf Andhra Pradesh landing page</h1>
		<?php if ( $page_id ) : ?>
			<p>Landing page: <strong><?php echo esc_html( get_the_title( $page_id ) ); ?></strong> (status: <code><?php echo esc_html( get_post_status( $page_id ) ); ?></code>) —
				<a href="<?php echo esc_url( get_edit_post_link( $page_id ) ); ?>">edit</a> ·
				<a href="<?php echo esc_url( get_preview_post_link( $page_id ) ); ?>" target="_blank" rel="noopener">preview</a></p>
		<?php endif; ?>
		<p>Fields marked <strong>verify</strong> must be confirmed by Re-Leaf before launch. Empty link fields hide the related link on the page rather than pointing somewhere unverified.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'releaf_ap' ); ?>
			<table class="form-table" role="presentation">
				<?php
				$field( 'phone', 'Sales phone (tel: link)', '<strong>Verify</strong> with the sales team. Digits with country code, e.g. +918075954048.' );
				$field( 'phone_display', 'Sales phone (as displayed)', 'e.g. +91 8075954048' );
				$field( 'whatsapp', 'WhatsApp number', '<strong>Verify.</strong> Digits only with country code, e.g. 918075954048.' );
				$field( 'whatsapp_text', 'WhatsApp prefilled message', 'Contains no personal data.' );
				$field( 'privacy_url', 'Privacy policy URL', '<strong>Required before launch.</strong> Use the site’s real privacy policy page.', 'url' );
				$field( 'product_url', 'Bio Septic Tank product page URL', 'Used for the breadcrumb and the “Explore Re-Leaf Bio Septic Tank product range” link.', 'url' );
				$field( 'stp_url', 'Bio STP page URL', 'Used for the “View Bio STP options” link.', 'url' );
				$field( 'proof_image_id', 'Approved product/installation photo (media ID)', 'Only a real, client-approved Re-Leaf photograph. Leave 0 to omit — no stock or illustration is substituted.', 'number' );
				$field( 'proof_caption', 'Photo caption / attribution', 'Must be truthful, e.g. where and what is shown.' );
				$field( 'notify_email', 'Lead notification email', 'Defaults to the site admin email.', 'email' );
				$field( 'rate_limit', 'Max enquiries per hour per connection', '', 'number' );
				?>
				<tr><th scope="row">Mobile sticky action bar</th><td><label><input type="checkbox" name="releaf_ap_settings[sticky_bar]" value="1" <?php checked( $o['sticky_bar'] ); ?>> Show “Get quote | Call | WhatsApp” bar on small screens</label></td></tr>
				<tr><th scope="row">Staging noindex</th><td><label><input type="checkbox" name="releaf_ap_settings[noindex]" value="1" <?php checked( $o['noindex'] ); ?>> Keep this page <code>noindex, nofollow</code></label><p class="description">Untick only after approval, when the page goes live.</p></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ---------------- Lead views ---------------- */

add_action(
	'add_meta_boxes_releaf_ap_lead',
	function () {
		add_meta_box( 'releaf-ap-lead', 'Enquiry details', 'releaf_ap_lead_box', 'releaf_ap_lead', 'normal', 'high' );
	}
);

/** Lead details box. */
function releaf_ap_lead_box( $post ) {
	$p = releaf_ap_lead_payload( $post->ID );
	unset( $p['project_type'], $p['timeline'], $p['capacity'] );
	$p['mail_status'] = get_post_meta( $post->ID, '_rl_mail_status', true );
	echo '<table class="widefat striped"><tbody>';
	foreach ( $p as $k => $v ) {
		printf( '<tr><th style="width:220px">%s</th><td>%s</td></tr>', esc_html( $k ), nl2br( esc_html( (string) $v ) ) );
	}
	echo '</tbody></table>';
}

add_filter(
	'manage_releaf_ap_lead_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox">',
			'title'    => 'Enquiry',
			'rl_type'  => 'Project type',
			'rl_cap'   => 'Capacity requested',
			'rl_time'  => 'Timeline',
			'rl_src'   => 'Source',
			'date'     => 'Received',
		);
	}
);

add_action(
	'manage_releaf_ap_lead_posts_custom_column',
	function ( $col, $id ) {
		$c   = releaf_ap_choices();
		$map = array(
			'rl_type' => array( 'project_type', 'project_type' ),
			'rl_cap'  => array( 'capacity', 'capacity' ),
			'rl_time' => array( 'timeline', 'timeline' ),
		);
		if ( isset( $map[ $col ] ) ) {
			$v = get_post_meta( $id, '_rl_' . $map[ $col ][0], true );
			echo esc_html( isset( $c[ $map[ $col ][1] ][ $v ] ) ? $c[ $map[ $col ][1] ][ $v ] : '—' );
		} elseif ( 'rl_src' === $col ) {
			$s = trim( get_post_meta( $id, '_rl_utm_source', true ) . ' / ' . get_post_meta( $id, '_rl_utm_campaign', true ), ' /' );
			echo esc_html( $s ? $s : 'direct / unknown' );
		}
	},
	10,
	2
);

/* ---------------- CSV export ---------------- */

add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'releaf_ap_lead' === $type ) {
			printf( '<a class="button" href="%s">Export CSV</a>', esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=releaf_ap_export' ), 'releaf_ap_export' ) ) );
		}
	}
);

add_action(
	'admin_post_releaf_ap_export',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'releaf_ap_export' ) ) {
			wp_die( 'Not allowed.' );
		}
		$ids = get_posts(
			array(
				'post_type'      => 'releaf_ap_lead',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=releaf-ap-enquiries-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out    = fopen( 'php://output', 'w' );
		$header = false;
		foreach ( $ids as $id ) {
			$row = releaf_ap_lead_payload( $id );
			if ( ! $header ) {
				fputcsv( $out, array_keys( $row ) );
				$header = true;
			}
			// Neutralise spreadsheet formula injection.
			$row = array_map(
				function ( $v ) {
					$v = (string) $v;
					return preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v;
				},
				$row
			);
			fputcsv( $out, $row );
		}
		fclose( $out ); // phpcs:ignore
		exit;
	}
);
