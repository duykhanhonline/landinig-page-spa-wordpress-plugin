<?php
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$spa_page_id      = get_the_ID();
$spa_hero_headline    = get_post_meta( $spa_page_id, '_spa_hero_headline', true );
$spa_hero_subheadline = get_post_meta( $spa_page_id, '_spa_hero_subheadline', true );
$spa_hero_bg_id        = get_post_meta( $spa_page_id, '_spa_hero_bg_id', true );
$spa_hero_bg_url       = $spa_hero_bg_id ? wp_get_attachment_image_url( $spa_hero_bg_id, 'full' ) : '';




?>

<main id="spa-landing" class="spa-landing-page">

	<section id="spa-hero" class="spa-section"<?php echo $spa_hero_bg_url ? ' style="background-image:url(' . esc_url( $spa_hero_bg_url ) . ');"' : ''; ?>>
		<?php if ( $spa_hero_headline ) : ?>
			<h1 class="spa-hero-headline"><?php echo esc_html( $spa_hero_headline ); ?></h1>
		<?php endif; ?>
		<?php if ( $spa_hero_subheadline ) : ?>
			<p class="spa-hero-subheadline"><?php echo esc_html( $spa_hero_subheadline ); ?></p>
		<?php endif; ?>
	</section>

	<section id="spa-services" class="spa-section">
		<?php
		$spa_services = new WP_Query( array(
			'post_type'      => 'spa_service',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_services->have_posts() ) : ?>
			<div class="spa-services-grid">
				<?php while ( $spa_services->have_posts() ) : $spa_services->the_post(); ?>
					<?php
					$spa_svc_id          = get_the_ID();
					$spa_svc_description = get_post_meta( $spa_svc_id, '_spa_svc_description', true );
					$spa_svc_price_from  = get_post_meta( $spa_svc_id, '_spa_svc_price_from', true );
					$spa_svc_icon_id     = get_post_meta( $spa_svc_id, '_spa_svc_icon_id', true );
					$spa_svc_icon_url    = $spa_svc_icon_id ? wp_get_attachment_image_url( $spa_svc_icon_id, 'thumbnail' ) : '';
					?>
					<div class="spa-service-card">
						<?php if ( $spa_svc_icon_url ) : ?>
							<img class="spa-service-icon" src="<?php echo esc_url( $spa_svc_icon_url ); ?>" alt="">
						<?php endif; ?>
						<h3 class="spa-service-name"><?php echo esc_html( get_the_title() ); ?></h3>
						<?php if ( $spa_svc_description ) : ?>
							<p class="spa-service-description"><?php echo esc_html( $spa_svc_description ); ?></p>
						<?php endif; ?>
						<?php if ( $spa_svc_price_from ) : ?>
							<p class="spa-service-price">From $<?php echo esc_html( number_format_i18n( (float) $spa_svc_price_from, 0 ) ); ?></p>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<section id="spa-video-showcase" class="spa-section">
		<?php
		$spa_video_posts = get_posts( array(
			'post_type'      => 'spa_video',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'post_status'    => 'publish',
		) );
		$spa_video_post = $spa_video_posts ? $spa_video_posts[0] : null;
		?>
		<?php if ( $spa_video_post ) : ?>
			<?php
			$spa_video_thumb_id  = get_post_meta( $spa_video_post->ID, '_spa_video_thumb_id', true );
			$spa_video_thumb_url = $spa_video_thumb_id ? wp_get_attachment_image_url( $spa_video_thumb_id, 'large' ) : '';
			$spa_video_vimeo_id  = SPA_Video_CPT::get_vimeo_id( get_post_meta( $spa_video_post->ID, '_spa_video_vimeo_url', true ) );
			?>
			<?php if ( $spa_video_thumb_url && $spa_video_vimeo_id ) : ?>
				<button type="button" class="spa-video-trigger" data-spa-video-trigger data-spa-video-id="<?php echo esc_attr( $spa_video_vimeo_id ); ?>" aria-label="Play video: <?php echo esc_attr( get_the_title( $spa_video_post ) ); ?>">
					<img class="spa-video-thumb" src="<?php echo esc_url( $spa_video_thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title( $spa_video_post ) ); ?>">
					<span class="spa-video-play-icon" aria-hidden="true"></span>
				</button>
			<?php endif; ?>
		<?php endif; ?>
	</section>

	<section id="spa-testimonials" class="spa-section">
		<?php
		$spa_testimonials = new WP_Query( array(
			'post_type'      => 'spa_testimonial',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_testimonials->have_posts() ) : ?>
			<div class="swiper spa-testimonials-swiper" data-spa-testimonials-swiper data-spa-autorotate="<?php echo SPA_Settings::is_autorotate_enabled() ? '1' : '0'; ?>">
				<div class="swiper-wrapper">
					<?php while ( $spa_testimonials->have_posts() ) : $spa_testimonials->the_post(); ?>
						<?php
						$spa_testi_id     = get_the_ID();
						$spa_testi_quote  = get_post_meta( $spa_testi_id, '_spa_testi_quote', true );
						$spa_testi_client = get_post_meta( $spa_testi_id, '_spa_testi_client_name', true );
						?>
						<blockquote class="swiper-slide spa-testimonial-card">
							<?php if ( $spa_testi_quote ) : ?>
								<p class="spa-testimonial-quote">&ldquo;<?php echo esc_html( $spa_testi_quote ); ?>&rdquo;</p>
							<?php endif; ?>
							<?php if ( $spa_testi_client ) : ?>
								<cite class="spa-testimonial-client"><?php echo esc_html( $spa_testi_client ); ?></cite>
							<?php endif; ?>
						</blockquote>
					<?php endwhile; ?>
				</div>
				<div class="swiper-pagination"></div>
			</div>
			<div class="spa-slider-controls">
				<button type="button" class="spa-slider-prev" data-spa-testimonials-prev aria-label="Previous testimonial">&larr;</button>
				<button type="button" class="spa-slider-next" data-spa-testimonials-next aria-label="Next testimonial">&rarr;</button>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<section id="spa-treatment-banners" class="spa-section" style="display:none">
		<?php
		$spa_treatments = new WP_Query( array(
			'post_type'      => 'spa_treatment',
			'posts_per_page' => 3,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_treatments->have_posts() ) : ?>
			<div class="spa-treatment-banners">
				<?php while ( $spa_treatments->have_posts() ) : $spa_treatments->the_post(); ?>
					<?php
					$spa_treat_id    = get_the_ID();
					$spa_treat_image = get_post_meta( $spa_treat_id, '_spa_treat_image_id', true );
					$spa_treat_image_url = $spa_treat_image ? wp_get_attachment_image_url( $spa_treat_image, 'large' ) : '';
					$spa_treat_link  = get_post_meta( $spa_treat_id, '_spa_treat_link_url', true );
					?>
					<div class="spa-treatment-banner"<?php echo $spa_treat_image_url ? ' style="background-image:url(' . esc_url( $spa_treat_image_url ) . ');"' : ''; ?>>
						<div class="spa-treatment-banner-content">
							<h3 class="spa-treatment-title"><?php echo esc_html( get_the_title() ); ?></h3>
							<?php if ( $spa_treat_link ) : ?>
								<a class="spa-treatment-link" href="<?php echo esc_url( $spa_treat_link ); ?>">Discover</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<section id="spa-gallery" class="spa-section">
		<?php
		$spa_gallery_raw = get_post_meta( $spa_page_id, '_spa_gallery_ids', true );
		$spa_gallery_ids = $spa_gallery_raw ? array_filter( array_map( 'absint', explode( ',', $spa_gallery_raw ) ) ) : array();
		?>
		<?php if ( $spa_gallery_ids ) : ?>
			<div class="spa-gallery-masonry">
				<?php foreach ( $spa_gallery_ids as $spa_gallery_attachment_id ) : ?>
					<?php $spa_gallery_url = wp_get_attachment_image_url( $spa_gallery_attachment_id, 'large' ); ?>
					<?php if ( $spa_gallery_url ) : ?>
						<img class="spa-gallery-photo" src="<?php echo esc_url( $spa_gallery_url ); ?>" alt="">
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>

	<section id="spa-packages" class="spa-section">
		<?php
		$spa_packages = new WP_Query( array(
			'post_type'      => 'spa_package',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_packages->have_posts() ) : ?>
			<div class="spa-packages-grid">
				<?php while ( $spa_packages->have_posts() ) : $spa_packages->the_post(); ?>
					<?php
					$spa_pkg_id            = get_the_ID();
					$spa_pkg_price         = get_post_meta( $spa_pkg_id, '_spa_price', true );
					$spa_pkg_billing_label = get_post_meta( $spa_pkg_id, '_spa_billing_label', true );
					$spa_pkg_features_raw  = get_post_meta( $spa_pkg_id, '_spa_features', true );
					$spa_pkg_features      = $spa_pkg_features_raw ? array_filter( array_map( 'trim', explode( "\n", $spa_pkg_features_raw ) ) ) : array();
					$spa_pkg_is_popular    = '1' === get_post_meta( $spa_pkg_id, '_spa_is_popular', true );
					$spa_pkg_cta_text      = get_post_meta( $spa_pkg_id, '_spa_cta_text', true );
					$spa_pkg_cta_link      = get_post_meta( $spa_pkg_id, '_spa_cta_link', true );
					?>
					<div class="spa-package-card<?php echo $spa_pkg_is_popular ? ' is-popular' : ''; ?>">
						<?php if ( $spa_pkg_is_popular ) : ?>
							<span class="spa-package-badge">Popular</span>
						<?php endif; ?>
						<h3 class="spa-package-title"><?php echo esc_html( get_the_title() ); ?></h3>
						<?php if ( '' !== $spa_pkg_price ) : ?>
							<p class="spa-package-price">
								$<?php echo esc_html( number_format_i18n( (float) $spa_pkg_price, 0 ) ); ?>
								<?php if ( $spa_pkg_billing_label ) : ?>
									<span class="spa-package-billing"><?php echo esc_html( $spa_pkg_billing_label ); ?></span>
								<?php endif; ?>
							</p>
						<?php endif; ?>
						<?php if ( $spa_pkg_features ) : ?>
							<ul class="spa-package-features">
								<?php foreach ( $spa_pkg_features as $spa_pkg_feature ) : ?>
									<li><?php echo esc_html( $spa_pkg_feature ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $spa_pkg_cta_link && $spa_pkg_cta_text ) : ?>
							<a class="spa-package-cta" href="<?php echo esc_url( $spa_pkg_cta_link ); ?>"><?php echo esc_html( $spa_pkg_cta_text ); ?></a>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<?php
	$spa_offer_headline    = get_post_meta( $spa_page_id, '_spa_offer_headline', true );
	$spa_offer_description = get_post_meta( $spa_page_id, '_spa_offer_description', true );
	$spa_offer_cta_text    = get_post_meta( $spa_page_id, '_spa_offer_cta_text', true );
	$spa_offer_cta_link    = get_post_meta( $spa_page_id, '_spa_offer_cta_link', true );
	$spa_offer_bg_id       = get_post_meta( $spa_page_id, '_spa_offer_bg_id', true );
	$spa_offer_bg_url      = $spa_offer_bg_id ? wp_get_attachment_image_url( $spa_offer_bg_id, 'large' ) : '';
	?>
	<?php if ( $spa_offer_headline ) : ?>
		<section id="spa-offer" class="spa-section"<?php echo $spa_offer_bg_url ? ' style="background-image:url(' . esc_url( $spa_offer_bg_url ) . ');"' : ''; ?>>
			<div class="spa-offer-content">
				<h2 class="spa-offer-headline"><?php echo esc_html( $spa_offer_headline ); ?></h2>
				<?php if ( $spa_offer_description ) : ?>
					<p class="spa-offer-description"><?php echo esc_html( $spa_offer_description ); ?></p>
				<?php endif; ?>
				<?php if ( $spa_offer_cta_link && $spa_offer_cta_text ) : ?>
					<a class="spa-offer-cta" href="<?php echo esc_url( $spa_offer_cta_link ); ?>"><?php echo esc_html( $spa_offer_cta_text ); ?></a>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section id="spa-hours" class="spa-section">
		<?php
		$spa_hours_query = new WP_Query( array(
			'post_type'      => 'spa_hours',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_hours_query->have_posts() ) : ?>
			<h2 class="spa-hours-title">Working Hours</h2>
			<ul class="spa-hours-list">
				<?php while ( $spa_hours_query->have_posts() ) : $spa_hours_query->the_post(); ?>
					<?php
					$spa_hours_id    = get_the_ID();
					$spa_hours_open  = get_post_meta( $spa_hours_id, '_spa_hours_open_time', true );
					$spa_hours_close = get_post_meta( $spa_hours_id, '_spa_hours_close_time', true );
					?>
					<li class="spa-hours-row">
						<span class="spa-hours-day"><?php echo esc_html( get_the_title() ); ?></span>
						<?php if ( $spa_hours_open && $spa_hours_close ) : ?>
							<span class="spa-hours-time">
								<?php echo esc_html( date_i18n( 'g:i A', strtotime( $spa_hours_open ) ) ); ?>
								&ndash;
								<?php echo esc_html( date_i18n( 'g:i A', strtotime( $spa_hours_close ) ) ); ?>
							</span>
						<?php else : ?>
							<span class="spa-hours-time">Closed</span>
						<?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<section id="spa-blog" class="spa-section">
		<?php
		$spa_blog_posts = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $spa_blog_posts->have_posts() ) : ?>
			<h2 class="spa-blog-title">From the Blog</h2>
			<div class="spa-blog-grid">
				<?php while ( $spa_blog_posts->have_posts() ) : $spa_blog_posts->the_post(); ?>
					<a class="spa-blog-card" href="<?php echo esc_url( get_permalink() ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="spa-blog-thumb"><?php echo get_the_post_thumbnail( get_the_ID(), 'medium' ); ?></div>
						<?php endif; ?>
						<h3 class="spa-blog-post-title"><?php echo esc_html( get_the_title() ); ?></h3>
						<p class="spa-blog-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						<span class="spa-blog-readmore">Read more</span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>

	<section id="spa-newsletter" class="spa-section">
		<div class="spa-newsletter-content">
			<h2 class="spa-newsletter-title">Stay in Touch</h2>
			<p class="spa-newsletter-subtitle">Sign up for seasonal offers and wellness tips.</p>
			<form class="spa-newsletter-form" data-spa-newsletter-form>
				<input type="email" class="spa-newsletter-input" name="email" placeholder="Your email address" required>
				<button type="submit" class="spa-newsletter-submit">Subscribe</button>
			</form>
			<p class="spa-newsletter-message" data-spa-newsletter-message hidden>Thanks for subscribing!</p>
		</div>
	</section>

	<?php
	$spa_footer_email     = SPA_Site_Settings::get_field_value( 'contact_email' );
	$spa_footer_phone     = SPA_Site_Settings::get_field_value( 'contact_phone' );
	$spa_footer_address   = SPA_Site_Settings::get_field_value( 'contact_address' );
	$spa_footer_facebook  = SPA_Site_Settings::get_field_value( 'social_facebook' );
	$spa_footer_instagram = SPA_Site_Settings::get_field_value( 'social_instagram' );

	$spa_footer_hours = new WP_Query( array(
		'post_type'      => 'spa_hours',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	) );
	?>
	<footer id="spa-footer" class="spa-section">
		<div class="spa-footer-grid">
			<div class="spa-footer-col">
				<h3 class="spa-footer-heading">Quick Links</h3>
				<ul class="spa-footer-links">
					<li><a href="#spa-services">Services</a></li>
					<li><a href="#spa-packages">Packages</a></li>
					<li><a href="#spa-gallery">Gallery</a></li>
					<li><a href="#spa-newsletter">Contact</a></li>
				</ul>
			</div>
			<div class="spa-footer-col">
				<h3 class="spa-footer-heading">Contact</h3>
				<?php if ( $spa_footer_address ) : ?>
					<p class="spa-footer-line"><?php echo esc_html( $spa_footer_address ); ?></p>
				<?php endif; ?>
				<?php if ( $spa_footer_phone ) : ?>
					<p class="spa-footer-line"><?php echo esc_html( $spa_footer_phone ); ?></p>
				<?php endif; ?>
				<?php if ( $spa_footer_email ) : ?>
					<p class="spa-footer-line"><a href="mailto:<?php echo esc_attr( antispambot( $spa_footer_email ) ); ?>"><?php echo esc_html( $spa_footer_email ); ?></a></p>
				<?php endif; ?>
			</div>

			<?php if ( $spa_footer_hours->have_posts() ) : ?>
				<div class="spa-footer-col">
					<h3 class="spa-footer-heading">Hours</h3>
					<?php while ( $spa_footer_hours->have_posts() ) : $spa_footer_hours->the_post(); ?>
						<?php
						$spa_footer_hours_open  = get_post_meta( get_the_ID(), '_spa_hours_open_time', true );
						$spa_footer_hours_close = get_post_meta( get_the_ID(), '_spa_hours_close_time', true );
						?>
						<p class="spa-footer-line">
							<?php echo esc_html( get_the_title() ); ?>:
							<?php if ( $spa_footer_hours_open && $spa_footer_hours_close ) : ?>
								<?php echo esc_html( date_i18n( 'g:i A', strtotime( $spa_footer_hours_open ) ) ); ?>&ndash;<?php echo esc_html( date_i18n( 'g:i A', strtotime( $spa_footer_hours_close ) ) ); ?>
							<?php else : ?>
								Closed
							<?php endif; ?>
						</p>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
			<?php if ( $spa_footer_facebook || $spa_footer_instagram ) : ?>
				<div class="spa-footer-col">
					<h3 class="spa-footer-heading">Follow Us</h3>
					<div class="spa-footer-social">
						<?php if ( $spa_footer_facebook ) : ?>
							<a href="<?php echo esc_url( $spa_footer_facebook ); ?>">Facebook</a>
						<?php endif; ?>
						<?php if ( $spa_footer_instagram ) : ?>
							<a href="<?php echo esc_url( $spa_footer_instagram ); ?>">Instagram</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</footer>

	<div id="spa-video-modal" class="spa-video-modal" data-spa-video-modal hidden>
		<div class="spa-video-modal-backdrop" data-spa-video-close></div>
		<div class="spa-video-modal-content">
			<button type="button" class="spa-video-modal-close" data-spa-video-close aria-label="Close video">&times;</button>
			<div class="spa-video-modal-embed" data-spa-video-embed></div>
		</div>
	</div>

</main>

<?php get_footer(); ?>
