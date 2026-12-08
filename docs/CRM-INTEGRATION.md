# Connecting the form to Re-Leaf's existing CRM

The plugin does **not** invent a CRM endpoint. Every valid enquiry is:

1. stored privately in WordPress (**AP Enquiries** in wp-admin, admins only),
2. emailed to the notification address (Settings → Re-Leaf AP Landing),
3. handed to the `releaf_ap_lead_created` action with the full payload.

Once the approved CRM / lead pipeline is known, connect it with a small
must-use plugin so credentials stay on the server (never in page JavaScript).

```php
<?php
// wp-content/mu-plugins/releaf-ap-crm.php
add_action( 'releaf_ap_lead_created', function ( $lead_id, $payload ) {
	// Store the secret in wp-config.php, e.g. define( 'RELEAF_CRM_TOKEN', '...' );
	$res = wp_remote_post( 'https://CRM-ENDPOINT-PROVIDED-BY-RELEAF', array(
		'timeout' => 8,
		'headers' => array( 'Authorization' => 'Bearer ' . RELEAF_CRM_TOKEN, 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( $payload ),
	) );
	$ok = ! is_wp_error( $res ) && wp_remote_retrieve_response_code( $res ) < 300;
	update_post_meta( $lead_id, '_rl_crm_status', $ok ? 'sent' : 'failed' );
}, 10, 2 );
```

If Re-Leaf already uses a form plugin with a CRM connection (Contact Form 7,
WPForms, Gravity Forms, Elementor Forms, …), the alternative is to map the same
fields in that plugin and replace the form block in `templates/landing.php`.
`REQUIRES DEVELOPER VERIFICATION`: which of these the live site uses.

## Payload fields

| Field | Example | Notes |
|---|---|---|
| `lead_id` | 42 | WordPress ID of the stored enquiry |
| `name`, `mobile`, `company`, `location` | `+919848012345` | mobile normalised to +E.164 |
| `project_type` / `project_type_label` | `hospitality` / `Hotel / resort / hostel` | |
| `capacity` / `capacity_requested` | `10k-20k` / `10,000–19,999 L` | **customer requirement**, not a product |
| `timeline` / `timeline_label` | `3-6m` / `3–6 months` | |
| `notes`, `consent` | | consent is always 1 (required) |
| `target_state` | `Andhra Pradesh` | set server-side |
| `landing_page` | `bioseptic-tanks-andhra-pradesh` | set server-side |
| `product_interest` | `Bioseptic Tank` | set server-side — not a portable-toilet rental lead |
| `lead_category` | `project_enquiry` | |
| `page_id`, `page_url`, `submitted_gmt` | | |
| `utm_source`, `utm_medium`, `utm_campaign`, `utm_content`, `utm_term`, `gclid`, `fbclid`, `landing_url`, `referrer` | | first touch in the browser session |
