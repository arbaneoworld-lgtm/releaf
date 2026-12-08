<?php
/**
 * Full-width page template (classic themes). Keeps the site's existing
 * header and footer; only the content area is replaced.
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="primary" class="releaf-ap-page">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
