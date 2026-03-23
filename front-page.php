<?php
/**
 * Homepage template (front-page.php)
 *
 * WordPress loads this file when a static front page is configured.
 * All content is driven by ACF fields set in:
 *   Appearance → Homepage Settings
 */

get_header();
?>

    <?php get_template_part( 'template-parts/hero-banner' ); ?>
    <?php get_template_part( 'template-parts/brand-logos' ); ?>
    <?php get_template_part( 'template-parts/new-arrivals' ); ?>

<?php
get_footer();
