<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand-mark" aria-hidden="true"></span>My Daily Hues</a>
		<div class="nav-wrap">
			<nav aria-label="<?php esc_attr_e( 'Legal and support', 'my-daily-hues' ); ?>">
				<a href="<?php echo esc_url( mdh_page_url( 'privacy' ) ); ?>" <?php echo is_page( 'privacy' ) ? 'aria-current="page"' : ''; ?>>Privacy</a>
				<a href="<?php echo esc_url( mdh_page_url( 'terms' ) ); ?>" <?php echo is_page( 'terms' ) ? 'aria-current="page"' : ''; ?>>Terms</a>
				<a href="<?php echo esc_url( mdh_page_url( 'mydata' ) ); ?>" <?php echo is_page( 'mydata' ) ? 'aria-current="page"' : ''; ?>>My data</a>
				<a href="<?php echo esc_url( mdh_page_url( 'support' ) ); ?>" <?php echo is_page( 'support' ) ? 'aria-current="page"' : ''; ?>>Support</a>
			</nav>
			<a class="store-button" href="<?php echo esc_url( mdh_app_store_url() ); ?>" target="_blank" rel="noopener">View on the App Store</a>
		</div>
	</div>
</header>
