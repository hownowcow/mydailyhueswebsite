<?php
/**
 * My Daily Hues theme setup.
 *
 * @package MyDailyHues
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MDH_THEME_VERSION', '1.0.2' );

function mdh_google_tag_manager_head() {
	?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-T749BX2X');</script>
	<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'mdh_google_tag_manager_head', 1 );

function mdh_google_tag_manager_body() {
	?>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T749BX2X" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<?php
}
add_action( 'wp_body_open', 'mdh_google_tag_manager_body', 1 );

function mdh_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script', 'search-form', 'gallery', 'caption' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'my-daily-hues' ),
		)
	);
}
add_action( 'after_setup_theme', 'mdh_theme_setup' );

function mdh_enqueue_assets() {
	wp_enqueue_style( 'mdh-site', get_theme_file_uri( 'assets/css/site.css' ), array(), MDH_THEME_VERSION );
	if ( is_page( 'support' ) && ! mdh_contact_form_shortcode() ) {
		wp_enqueue_script( 'mdh-support', get_theme_file_uri( 'assets/js/support.js' ), array(), MDH_THEME_VERSION, true );
		wp_localize_script( 'mdh-support', 'mdhSupport', array( 'email' => mdh_support_email() ) );
	}
}
add_action( 'wp_enqueue_scripts', 'mdh_enqueue_assets' );

function mdh_app_store_url() {
	return get_theme_mod( 'mdh_app_store_url', 'https://apps.apple.com/us/search?term=my%20daily%20hues' );
}

function mdh_support_email() {
	return sanitize_email( get_theme_mod( 'mdh_support_email', 'info@cowts.com' ) );
}

function mdh_contact_form_shortcode() {
	$shortcode = trim( (string) get_theme_mod( 'mdh_cf7_shortcode', '' ) );
	if ( $shortcode ) {
		return $shortcode;
	}

	if ( post_type_exists( 'wpcf7_contact_form' ) ) {
		$forms = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'publish', 'title' => 'Support', 'numberposts' => 1 ) );
		if ( ! empty( $forms ) ) {
			return '[contact-form-7 id="' . absint( $forms[0]->ID ) . '" title="Support"]';
		}
	}

	return '';
}

function mdh_customize_register( $customizer ) {
	$customizer->add_section(
		'mdh_settings',
		array(
			'title'    => __( 'My Daily Hues settings', 'my-daily-hues' ),
			'priority' => 30,
		)
	);

	$customizer->add_setting( 'mdh_app_store_url', array( 'default' => mdh_app_store_url(), 'sanitize_callback' => 'esc_url_raw' ) );
	$customizer->add_control( 'mdh_app_store_url', array( 'label' => __( 'App Store URL', 'my-daily-hues' ), 'section' => 'mdh_settings', 'type' => 'url' ) );
	$customizer->add_setting( 'mdh_support_email', array( 'default' => 'info@cowts.com', 'sanitize_callback' => 'sanitize_email' ) );
	$customizer->add_control( 'mdh_support_email', array( 'label' => __( 'Support email', 'my-daily-hues' ), 'section' => 'mdh_settings', 'type' => 'email' ) );
	$customizer->add_setting( 'mdh_cf7_shortcode', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$customizer->add_control( 'mdh_cf7_shortcode', array( 'label' => __( 'Contact Form 7 shortcode', 'my-daily-hues' ), 'description' => __( 'Optional. If blank, the theme automatically finds a Contact Form 7 form titled Support.', 'my-daily-hues' ), 'section' => 'mdh_settings', 'type' => 'text' ) );
}
add_action( 'customize_register', 'mdh_customize_register' );

function mdh_create_required_pages() {
	$pages = array(
		'home'    => 'My Daily Hues',
		'privacy' => 'Privacy Policy',
		'terms'   => 'Terms of Use',
		'mydata'  => 'Data Retention',
		'support' => 'Support',
	);

	$ids = array();
	foreach ( $pages as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[ $slug ] = $page->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
	}

	if ( ! empty( $ids['home'] ) && ! is_wp_error( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'mdh_create_required_pages' );

function mdh_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}
