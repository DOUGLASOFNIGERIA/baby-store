<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'little-sprout' ); ?></a>
<header class="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Little Sprout home', 'little-sprout' ); ?>">
		<span class="brand-mark" aria-hidden="true">✿</span>
		<span><?php bloginfo( 'name' ); ?></span>
	</a>
	<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Main navigation', 'little-sprout' ); ?>">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>' ) ); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>"><?php esc_html_e( 'Shop', 'little-sprout' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#our-story' ) ); ?>"><?php esc_html_e( 'Our story', 'little-sprout' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>"><?php esc_html_e( 'Journal', 'little-sprout' ); ?></a>
		<?php endif; ?>
	</nav>
	<a class="bag-link" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/#shop' ) ); ?>">
		<?php esc_html_e( 'Your bag', 'little-sprout' ); ?>
		<span class="bag-count" data-bag-count aria-live="polite"><?php echo esc_html( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : '0' ); ?></span>
	</a>
</header>
