<?php
/**
 * Toposel Shop Theme — functions.php
 * Uses FREE ACF (fields attached to the front page, no Options Page needed)
 */

defined( 'ABSPATH' ) || exit;

define( 'TOPOSEL_VERSION', '1.0.1' );
define( 'TOPOSEL_DIR', get_template_directory() );
define( 'TOPOSEL_URI', get_template_directory_uri() );

/* =========================================================
   THEME SETUP
   ========================================================= */
add_action( 'after_setup_theme', 'toposel_setup' );
function toposel_setup() {
    load_theme_textdomain( 'toposel-shop', TOPOSEL_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    register_nav_menus( [ 'primary' => esc_html__( 'Primary Menu', 'toposel-shop' ) ] );
}

/* =========================================================
   ENQUEUE ASSETS
   ========================================================= */
add_action( 'wp_enqueue_scripts', 'toposel_enqueue_assets' );
function toposel_enqueue_assets() {
    wp_enqueue_style( 'toposel-fonts',
        'https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800;900&display=swap',
        [], null );
    wp_enqueue_style( 'toposel-style', TOPOSEL_URI . '/style.css', [ 'toposel-fonts' ], TOPOSEL_VERSION );
    wp_enqueue_script( 'toposel-main', TOPOSEL_URI . '/assets/js/main.js', [], TOPOSEL_VERSION, true );
}

/* =========================================================
   ACF FIELD GROUPS
   All fields attached to the front page (free ACF compatible!)
   ========================================================= */
add_action( 'acf/init', 'toposel_register_acf_fields' );
function toposel_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    /* ----- 1. ANNOUNCEMENT BAR ----- */
    acf_add_local_field_group([
        'key'    => 'group_announcement_bar',
        'title'  => '📢 Announcement Bar',
        'fields' => [
            [
                'key'           => 'field_announcement_text',
                'label'         => 'Announcement Text',
                'name'          => 'announcement_text',
                'type'          => 'text',
                'instructions'  => 'Short promo message shown in the black bar at the top.',
                'default_value' => 'Sign up and get 20% off to your first order. Sign Up Now',
            ],
            [
                'key'          => 'field_announcement_link',
                'label'        => 'Announcement Link URL (optional)',
                'name'         => 'announcement_link',
                'type'         => 'url',
                'instructions' => 'If set, the announcement text becomes a clickable link.',
            ],
        ],
        'location'   => [[[ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ]]],
        'menu_order' => 1,
        'active'     => true,
    ]);

    /* ----- 2. HEADER ----- */
    acf_add_local_field_group([
        'key'    => 'group_header',
        'title'  => '🏷️ Header / Logo',
        'fields' => [
            [
                'key'           => 'field_header_logo',
                'label'         => 'Logo Image',
                'name'          => 'header_logo',
                'type'          => 'image',
                'instructions'  => 'Upload your logo. Leave empty to show text logo below.',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
            ],
            [
                'key'           => 'field_header_logo_text',
                'label'         => 'Logo Text (shown if no image)',
                'name'          => 'header_logo_text',
                'type'          => 'text',
                'default_value' => 'SHOP.CO',
            ],
        ],
        'location'   => [[[ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ]]],
        'menu_order' => 2,
        'active'     => true,
    ]);

    /* ----- 3. HERO BANNER ----- */
    acf_add_local_field_group([
        'key'    => 'group_hero_banner',
        'title'  => '🖼️ Hero Banner',
        'fields' => [
            [
                'key'           => 'field_hero_image',
                'label'         => 'Background Image',
                'name'          => 'hero_image',
                'type'          => 'image',
                'instructions'  => 'Upload a portrait photo. Recommended: 390x540px.',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'           => 'field_hero_heading',
                'label'         => 'Heading',
                'name'          => 'hero_heading',
                'type'          => 'textarea',
                'default_value' => "FIND CLOTHES\nTHAT MATCHES\nYOUR STYLE",
                'rows'          => 3,
            ],
            [
                'key'           => 'field_hero_subheading',
                'label'         => 'Subheading',
                'name'          => 'hero_subheading',
                'type'          => 'textarea',
                'default_value' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality.',
                'rows'          => 2,
            ],
            [
                'key'           => 'field_hero_btn_text',
                'label'         => 'Button Text',
                'name'          => 'hero_btn_text',
                'type'          => 'text',
                'default_value' => 'Shop Now',
            ],
            [
                'key'           => 'field_hero_btn_link',
                'label'         => 'Button Link',
                'name'          => 'hero_btn_link',
                'type'          => 'url',
                'default_value' => '/shop',
            ],
            [
                'key'           => 'field_hero_stat_1_number',
                'label'         => 'Stat 1 Number',
                'name'          => 'hero_stat_1_number',
                'type'          => 'text',
                'default_value' => '200+',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_hero_stat_1_label',
                'label'         => 'Stat 1 Label',
                'name'          => 'hero_stat_1_label',
                'type'          => 'text',
                'default_value' => 'International Brands',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_hero_stat_2_number',
                'label'         => 'Stat 2 Number',
                'name'          => 'hero_stat_2_number',
                'type'          => 'text',
                'default_value' => '2,000+',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_hero_stat_2_label',
                'label'         => 'Stat 2 Label',
                'name'          => 'hero_stat_2_label',
                'type'          => 'text',
                'default_value' => 'High-Quality Products',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_hero_stat_3_number',
                'label'         => 'Stat 3 Number',
                'name'          => 'hero_stat_3_number',
                'type'          => 'text',
                'default_value' => '30,000+',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_hero_stat_3_label',
                'label'         => 'Stat 3 Label',
                'name'          => 'hero_stat_3_label',
                'type'          => 'text',
                'default_value' => 'Happy Customers',
                'wrapper'       => [ 'width' => '50' ],
            ],
        ],
        'location'   => [[[ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ]]],
        'menu_order' => 3,
        'active'     => true,
    ]);

    /* ----- 4. BRAND LOGOS ----- */
    acf_add_local_field_group([
        'key'    => 'group_brands',
        'title'  => '🏷️ Brand Logos Bar',
        'fields' => [
            [
                'key'           => 'field_brand_1_name',
                'label'         => 'Brand 1 Name',
                'name'          => 'brand_1_name',
                'type'          => 'text',
                'default_value' => 'VERSACE',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_1_logo',
                'label'         => 'Brand 1 Logo',
                'name'          => 'brand_1_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_2_name',
                'label'         => 'Brand 2 Name',
                'name'          => 'brand_2_name',
                'type'          => 'text',
                'default_value' => 'ZARA',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_2_logo',
                'label'         => 'Brand 2 Logo',
                'name'          => 'brand_2_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_3_name',
                'label'         => 'Brand 3 Name',
                'name'          => 'brand_3_name',
                'type'          => 'text',
                'default_value' => 'GUCCI',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_3_logo',
                'label'         => 'Brand 3 Logo',
                'name'          => 'brand_3_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_4_name',
                'label'         => 'Brand 4 Name',
                'name'          => 'brand_4_name',
                'type'          => 'text',
                'default_value' => 'PRADA',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_4_logo',
                'label'         => 'Brand 4 Logo',
                'name'          => 'brand_4_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_5_name',
                'label'         => 'Brand 5 Name',
                'name'          => 'brand_5_name',
                'type'          => 'text',
                'default_value' => 'Calvin Klein',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_5_logo',
                'label'         => 'Brand 5 Logo',
                'name'          => 'brand_5_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_6_name',
                'label'         => 'Brand 6 Name (optional)',
                'name'          => 'brand_6_name',
                'type'          => 'text',
                'wrapper'       => [ 'width' => '50' ],
            ],
            [
                'key'           => 'field_brand_6_logo',
                'label'         => 'Brand 6 Logo (optional)',
                'name'          => 'brand_6_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'wrapper'       => [ 'width' => '50' ],
            ],
        ],
        'location'   => [[[ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ]]],
        'menu_order' => 4,
        'active'     => true,
    ]);

    /* ----- 5. NEW ARRIVALS ----- */
    acf_add_local_field_group([
        'key'    => 'group_new_arrivals',
        'title'  => '🛍️ New Arrivals Section',
        'fields' => [
            [
                'key'           => 'field_new_arrivals_title',
                'label'         => 'Section Title',
                'name'          => 'new_arrivals_title',
                'type'          => 'text',
                'default_value' => 'NEW ARRIVALS',
            ],
            [
                'key'          => 'field_new_arrivals_category',
                'label'        => 'Product Category',
                'name'         => 'new_arrivals_category',
                'type'         => 'taxonomy',
                'instructions' => 'Select which WooCommerce category to show products from.',
                'taxonomy'     => 'product_cat',
                'field_type'   => 'select',
                'multiple'     => 0,
                'allow_null'   => 1,
                'return_format'=> 'id',
            ],
            [
                'key'           => 'field_new_arrivals_count',
                'label'         => 'Number of Products to Show',
                'name'          => 'new_arrivals_count',
                'type'          => 'number',
                'default_value' => 2,
                'min'           => 1,
                'max'           => 8,
            ],
            [
                'key'           => 'field_view_all_link',
                'label'         => '"View All" Link',
                'name'          => 'new_arrivals_view_all_link',
                'type'          => 'url',
                'default_value' => '/shop',
            ],
        ],
        'location'   => [[[ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ]]],
        'menu_order' => 5,
        'active'     => true,
    ]);
}

/* =========================================================
   HELPER — get ACF field from the front page
   ========================================================= */
function toposel_option( string $key, $fallback = '' ) {
    if ( ! function_exists( 'get_field' ) ) return $fallback;
    $front_page_id = get_option( 'page_on_front' );
    if ( ! $front_page_id ) return $fallback;
    $value = get_field( $key, $front_page_id );
    return ( $value !== null && $value !== false && $value !== '' ) ? $value : $fallback;
}

/* =========================================================
   HELPER — render star rating HTML
   ========================================================= */
function toposel_render_stars( float $rating, int $max = 5 ): string {
    $html = '<span class="ts-stars" aria-label="' . esc_attr( $rating . ' out of ' . $max ) . '">';
    for ( $i = 1; $i <= $max; $i++ ) {
        if ( $rating >= $i ) {
            $html .= '<span class="ts-stars__star filled" aria-hidden="true">&#9733;</span>';
        } elseif ( $rating >= $i - 0.5 ) {
            $html .= '<span class="ts-stars__star half" aria-hidden="true">&#9733;</span>';
        } else {
            $html .= '<span class="ts-stars__star" aria-hidden="true">&#9733;</span>';
        }
    }
    $html .= '</span>';
    return $html;
}

/* =========================================================
   ADMIN NOTICE — if ACF not active
   ========================================================= */
add_action( 'admin_notices', 'toposel_acf_notice' );
function toposel_acf_notice() {
    if ( function_exists( 'acf_add_local_field_group' ) ) return;
    echo '<div class="notice notice-warning is-dismissible"><p><strong>Toposel Shop</strong> requires <a href="https://wordpress.org/plugins/advanced-custom-fields/" target="_blank">Advanced Custom Fields</a> to be installed and activated.</p></div>';
}

/* =========================================================
   WOOCOMMERCE
   ========================================================= */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );
