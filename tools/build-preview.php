<?php
/**
 * Builds preview/index.html from the real plugin template so the review
 * preview can never drift from what WordPress renders.
 * Usage: php tools/build-preview.php
 */
define( 'ABSPATH', __DIR__ );
define( 'RELEAF_AP_SLUG', 'bioseptic-tanks-andhra-pradesh' );

// Minimal WordPress stubs (output escaping identical in intent).
function add_action() {}
function add_filter() {}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function home_url( $p = '' ) { return 'https://releaf.in' . $p; }
function get_option( $k, $d = false ) { return $d; }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }

$root = dirname( __DIR__ );
require $root . '/wp-plugin/releaf-ap-landing/includes/options.php';
require $root . '/wp-plugin/releaf-ap-landing/includes/fields.php';

$o       = releaf_ap_opt();
$choices = releaf_ap_choices();
$img     = 'assets/img/';
$preview = true;

ob_start();
include $root . '/wp-plugin/releaf-ap-landing/templates/landing.php';
$body = ob_get_clean();

$html = <<<HTML
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>REVIEW PREVIEW · Bio Septic Tanks in Andhra Pradesh | Project Quotes | Re-Leaf</title>
<meta name="description" content="Bioseptic tank enquiries for apartments, hotels, hospitals and projects across Andhra Pradesh. Share location, capacity and timeline to request a Re-Leaf quote.">
<link rel="preload" as="image" href="assets/img/releaf-andhra-pradesh-project-hero.svg" fetchpriority="high">
<link rel="stylesheet" href="assets/css/releaf-ap.css">
<style>
  body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: #F7F8F3; }
  .pv-bar { background: #182820; color: #EEDFC8; font: 600 13px/1.4 system-ui, sans-serif; padding: 10px 16px; text-align: center; }
  .pv-head, .pv-foot { background: #fff; border-bottom: 1px solid #DCE3DA; padding: 18px 16px; text-align: center; color: #4A5A52; font: 14px system-ui, sans-serif; }
  .pv-foot { border-top: 1px solid #DCE3DA; border-bottom: 0; }
</style>
</head>
<body>
<div class="pv-bar">Review preview only. On releaf.in this page sits inside the existing WordPress header and footer.</div>
<div class="pv-head">[ Existing Re-Leaf site header ]</div>
$body
<div class="pv-foot">[ Existing Re-Leaf site footer ]</div>
<script src="assets/js/releaf-ap.js" defer></script>
</body>
</html>
HTML;

@mkdir( $root . '/preview', 0775, true );
file_put_contents( $root . '/preview/index.html', $html );
// Copy assets so the preview folder is self-contained.
foreach ( array( 'css', 'js', 'img' ) as $d ) {
	@mkdir( $root . "/preview/assets/$d", 0775, true );
	foreach ( glob( $root . "/wp-plugin/releaf-ap-landing/assets/$d/*" ) as $f ) {
		copy( $f, $root . "/preview/assets/$d/" . basename( $f ) );
	}
}
echo "preview/index.html written\n";
