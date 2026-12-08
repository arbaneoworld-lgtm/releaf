<?php
/**
 * Front end: shortcode, page-scoped assets, optional full-width page
 * template (classic themes), staging noindex and hero preload.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

/** Is the current request the AP landing page? */
function releaf_ap_is_landing() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_post();
	if ( ! $post ) {
		return false;
	}
	return (int) $post->ID === (int) get_option( 'releaf_ap_page_id' ) || has_shortcode( $post->post_content, 'releaf_ap_landing' );
}

/** Page-scoped assets only; nothing loads site-wide. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! releaf_ap_is_landing() ) {
			return;
		}
		wp_enqueue_style( 'releaf-ap', RELEAF_AP_URL . 'assets/css/releaf-ap.css', array(), RELEAF_AP_VERSION );
		wp_enqueue_script( 'releaf-ap', RELEAF_AP_URL . 'assets/js/releaf-ap.js', array(), RELEAF_AP_VERSION, true );
		wp_localize_script(
			'releaf-ap',
			'RELEAF_AP',
			array(
				'tokenUrl'  => esc_url_raw( rest_url( 'releaf-ap/v1/token' ) ),
				'submitUrl' => esc_url_raw( rest_url( 'releaf-ap/v1/enquiry' ) ),
				'mode'      => 'live',
			)
		);
	}
);

/** Defer the landing script. */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		return 'releaf-ap' === $handle && false === strpos( $tag, ' defer' ) ? str_replace( ' src=', ' defer src=', $tag ) : $tag;
	},
	10,
	2
);

/** Preload the hero illustration (likely LCP element). */
add_action(
	'wp_head',
	function () {
		if ( releaf_ap_is_landing() ) {
			printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( RELEAF_AP_URL . 'assets/img/releaf-andhra-pradesh-project-hero.svg' ) );
		}
	},
	2
);

/** Keep the page out of search while the "staging noindex" setting is on. */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( releaf_ap_is_landing() && releaf_ap_opt( 'noindex' ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	},
	99
);

/** Shortcode renderer. */
add_shortcode(
	'releaf_ap_landing',
	function () {
		$o       = releaf_ap_opt();
		$choices = releaf_ap_choices();
		$img     = RELEAF_AP_URL . 'assets/img/';
		$preview = false;
		ob_start();
		include RELEAF_AP_DIR . 'templates/landing.php';
		return ob_get_clean();
	}
);

/* ---------- Optional full-width template for classic themes ---------- */

add_filter(
	'theme_page_templates',
	function ( $templates ) {
		$templates['releaf-ap-full-width'] = 'Re-Leaf landing (full width)';
		return $templates;
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		if ( is_page() && 'releaf-ap-full-width' === get_page_template_slug() && ! wp_is_block_theme() ) {
			return RELEAF_AP_DIR . 'templates/page-full-width.php';
		}
		return $template;
	}
);

/**
 * Single-H1 rule: the landing page provides its own H1, so suppress the
 * block theme's Post Title block on this page only. (Classic themes: use the
 * "Re-Leaf landing (full width)" template, which prints no title.)
 */
add_filter(
	'render_block_core/post-title',
	function ( $html, $block ) {
		if ( releaf_ap_is_landing() && false !== strpos( $html, '<h1' ) ) {
			return '';
		}
		return $html;
	},
	10,
	2
);
