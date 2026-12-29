<?php
get_header();

$demo_products = array(
	array(
		'name'     => __( 'Cloud Soft Wash', 'little-sprout' ),
		'category' => __( 'Bath time', 'little-sprout' ),
		'price'    => '$18.00',
		'image'    => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=850&q=85',
		'badge'    => __( 'Bestseller', 'little-sprout' ),
	),
	array(
		'name'     => __( 'Dewdrop Baby Oil', 'little-sprout' ),
		'category' => __( 'Skin care', 'little-sprout' ),
		'price'    => '$22.00',
		'image'    => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=850&q=85',
		'badge'    => __( 'Plant based', 'little-sprout' ),
	),
	array(
		'name'     => __( 'Calm & Cozy Balm', 'little-sprout' ),
		'category' => __( 'Everyday care', 'little-sprout' ),
		'price'    => '$16.00',
		'image'    => 'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=850&q=85',
		'badge'    => __( 'Gentle favorite', 'little-sprout' ),
	),
	array(
		'name'     => __( 'Little One Gift Set', 'little-sprout' ),
		'category' => __( 'Gift sets', 'little-sprout' ),
		'price'    => '$42.00',
		'image'    => 'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=850&q=85',
		'badge'    => __( 'A lovely gift', 'little-sprout' ),
	),
);

$products = function_exists( 'wc_get_products' )
	? wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 4,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	)
	: array();
?>
<main id="main-content" class="site-main">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero-copy">
			<p class="eyebrow"><?php esc_html_e( 'Thoughtful care, from day one', 'little-sprout' ); ?></p>
			<h1 id="hero-title"><?php esc_html_e( 'A softer start for ', 'little-sprout' ); ?><em><?php esc_html_e( 'little ones.', 'little-sprout' ); ?></em></h1>
			<p class="hero-description"><?php esc_html_e( 'Gentle everyday essentials, made with care for the tiniest people and the planet they’ll grow up in.', 'little-sprout' ); ?></p>
			<a class="button" href="#shop"><?php esc_html_e( 'Shop our essentials', 'little-sprout' ); ?></a>
		</div>
		<div class="hero-visual">
			<img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?auto=format&fit=crop&w=1300&q=90" alt="<?php esc_attr_e( 'A peaceful moment with a newborn', 'little-sprout' ); ?>">
			<div class="hero-note"><?php esc_html_e( 'Made for tiny, tender days', 'little-sprout' ); ?></div>
		</div>
	</section>

	<section class="benefits" aria-label="<?php esc_attr_e( 'Our promises', 'little-sprout' ); ?>">
		<div class="benefit"><span class="benefit-icon" aria-hidden="true">✿</span><?php esc_html_e( 'Kind to delicate skin', 'little-sprout' ); ?></div>
		<div class="benefit"><span class="benefit-icon" aria-hidden="true">♡</span><?php esc_html_e( 'Thoughtfully made', 'little-sprout' ); ?></div>
		<div class="benefit"><span class="benefit-icon" aria-hidden="true">⌂</span><?php esc_html_e( 'Free shipping over $50', 'little-sprout' ); ?></div>
	</section>

	<section class="section" id="shop" aria-labelledby="shop-heading">
		<div class="section-heading">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'The little essentials', 'little-sprout' ); ?></p>
				<h2 id="shop-heading"><?php esc_html_e( 'Made for their firsts.', 'little-sprout' ); ?></h2>
			</div>
			<p><?php esc_html_e( 'Simple, soothing care for bath time, cuddle time, and everything in between.', 'little-sprout' ); ?></p>
		</div>
		<?php if ( empty( $products ) ) : ?>
			<p class="demo-notice"><?php esc_html_e( 'Preview catalog — connect WooCommerce to manage products and take orders.', 'little-sprout' ); ?></p>
		<?php endif; ?>
		<div class="product-grid">
			<?php if ( ! empty( $products ) ) : ?>
				<?php foreach ( $products as $product ) : ?>
					<?php
					$product_id = $product->get_id();
					$image      = $product->get_image_id()
						? wp_get_attachment_image( $product->get_image_id(), 'large', false, array( 'class' => 'product-image' ) )
						: '<img class="product-image" src="' . esc_url( 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=850&q=85' ) . '" alt="">';
					$terms      = get_the_terms( $product_id, 'product_cat' );
					$category   = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'Baby essentials', 'little-sprout' );
					?>
					<article class="product-card">
						<a class="product-image-wrap" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
							<?php echo wp_kses_post( $image ); ?>
							<span class="product-badge"><?php esc_html_e( 'Little favorite', 'little-sprout' ); ?></span>
						</a>
						<div class="product-details">
							<p class="product-category"><?php echo esc_html( $category ); ?></p>
							<h3 class="product-title"><a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
							<div class="product-bottom">
								<span class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
								<a class="add-to-bag" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"><?php esc_html_e( 'Shop now', 'little-sprout' ); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php else : ?>
				<?php foreach ( $demo_products as $product ) : ?>
					<article class="product-card">
						<a class="product-image-wrap" href="#newsletter" aria-label="<?php echo esc_attr( sprintf( __( 'Learn more about %s', 'little-sprout' ), $product['name'] ) ); ?>">
							<img class="product-image" src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" loading="lazy">
							<span class="product-badge"><?php echo esc_html( $product['badge'] ); ?></span>
						</a>
						<div class="product-details">
							<p class="product-category"><?php echo esc_html( $product['category'] ); ?></p>
							<h3 class="product-title"><?php echo esc_html( $product['name'] ); ?></h3>
							<div class="product-bottom">
								<span class="product-price"><?php echo esc_html( $product['price'] ); ?></span>
								<button class="add-to-bag" type="button" data-add-to-bag><?php esc_html_e( 'Add to bag', 'little-sprout' ); ?></button>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</section>

	<section class="story" id="our-story" aria-labelledby="story-heading">
		<div class="story-image">
			<img src="https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1100&q=85" alt="<?php esc_attr_e( 'A parent cuddling their little one', 'little-sprout' ); ?>" loading="lazy">
		</div>
		<div class="story-copy">
			<p class="eyebrow"><?php esc_html_e( 'A little about us', 'little-sprout' ); ?></p>
			<h2 id="story-heading"><?php esc_html_e( 'Big love for the littlest details.', 'little-sprout' ); ?></h2>
			<p><?php esc_html_e( 'We believe caring for a baby should feel simple. That’s why we focus on gentle ingredients, thoughtful packaging, and the everyday rituals that bring you closer.', 'little-sprout' ); ?></p>
			<a class="button button-outline" href="#newsletter"><?php esc_html_e( 'Get to know us', 'little-sprout' ); ?></a>
		</div>
	</section>

	<section class="newsletter" id="newsletter" aria-labelledby="newsletter-heading">
		<p class="eyebrow"><?php esc_html_e( 'A note from us', 'little-sprout' ); ?></p>
		<h2 id="newsletter-heading"><?php esc_html_e( 'Good things grow here.', 'little-sprout' ); ?></h2>
		<p><?php esc_html_e( 'Sign up for gentle tips, new arrivals, and a little treat on your first order.', 'little-sprout' ); ?></p>
		<form class="newsletter-form" data-newsletter-form>
			<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Your email address', 'little-sprout' ); ?></label>
			<input id="newsletter-email" name="email" type="email" placeholder="<?php esc_attr_e( 'Your email address', 'little-sprout' ); ?>" required>
			<button class="button" type="submit"><?php esc_html_e( 'Count me in', 'little-sprout' ); ?></button>
		</form>
		<p class="newsletter-message" data-newsletter-message aria-live="polite"></p>
	</section>
</main>
<div class="cart-toast" role="status" aria-live="polite" data-cart-toast><?php esc_html_e( 'Added to your bag', 'little-sprout' ); ?></div>
<?php get_footer(); ?>
