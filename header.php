<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="ts-mobile-wrapper">

    <?php
    /* =====================================================
       ANNOUNCEMENT BAR
       ===================================================== */
    $announcement_text = toposel_option(
        'announcement_text',
        'Sign up and get 20% off to your first order. <a href="/shop">Sign Up Now</a>'
    );
    if ( $announcement_text ) : ?>
        <div class="ts-announcement-bar" role="banner" aria-label="<?php esc_attr_e( 'Announcement', 'toposel-shop' ); ?>">
            <p class="ts-announcement-bar__text">
                <?php echo wp_kses( $announcement_text, [
                    'a'      => [ 'href' => [], 'target' => [], 'rel' => [] ],
                    'strong' => [],
                    'em'     => [],
                    'span'   => [ 'class' => [] ],
                ] ); ?>
            </p>
        </div>
    <?php endif; ?>

    <?php
    /* =====================================================
       HEADER
       ===================================================== */
    $logo_image    = toposel_option( 'header_logo' );
    $logo_text     = toposel_option( 'header_logo_text', 'SHOP.CO' );
    ?>
    <header class="ts-header" role="banner">

        <!-- Hamburger / Menu -->
        <button class="ts-header__menu-btn" aria-label="<?php esc_attr_e( 'Open menu', 'toposel-shop' ); ?>" aria-expanded="false" aria-controls="ts-nav">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ts-header__logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?> <?php esc_attr_e( '– Home', 'toposel-shop' ); ?>">
            <?php if ( $logo_image && ! empty( $logo_image['url'] ) ) : ?>
                <img
                    src="<?php echo esc_url( $logo_image['url'] ); ?>"
                    alt="<?php echo esc_attr( $logo_image['alt'] ?: bloginfo( 'name' ) ); ?>"
                    width="<?php echo esc_attr( $logo_image['width'] ?? 120 ); ?>"
                    height="<?php echo esc_attr( $logo_image['height'] ?? 28 ); ?>"
                    loading="eager"
                >
            <?php else : ?>
                <?php echo esc_html( $logo_text ); ?>
            <?php endif; ?>
        </a>

        <!-- Actions: Search, Cart, Account -->
        <nav class="ts-header__actions" aria-label="<?php esc_attr_e( 'Header actions', 'toposel-shop' ); ?>">
            <a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="<?php esc_attr_e( 'Search', 'toposel-shop' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </a>

            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'toposel-shop' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </a>
            <?php endif; ?>

            <a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) : '#' ); ?>" aria-label="<?php esc_attr_e( 'Account', 'toposel-shop' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
        </nav>

    </header>
