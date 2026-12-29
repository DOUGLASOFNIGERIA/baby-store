<footer class="site-footer">
	<div>
		<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<p class="footer-note"><?php esc_html_e( 'Little things, lots of love.', 'little-sprout' ); ?></p>
	</div>
	<nav class="footer-links" aria-label="<?php esc_attr_e( 'Footer navigation', 'little-sprout' ); ?>">
		<a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>"><?php esc_html_e( 'Shop all', 'little-sprout' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#our-story' ) ); ?>"><?php esc_html_e( 'About us', 'little-sprout' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>"><?php esc_html_e( 'Get in touch', 'little-sprout' ); ?></a>
	</nav>
</footer>
<?php wp_footer(); ?>
</body>
</html>
