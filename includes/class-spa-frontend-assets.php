<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Frontend_Assets {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue() {
		if ( ! is_page_template( 'spa-landing-template.php' ) ) {
			return;
		}

		wp_enqueue_style(
			'swiper',
			SPA_LANDING_URL . 'assets/vendor/swiper/swiper-bundle.min.css',
			array(),
			'11.0.0'
		);

		wp_enqueue_style(
			'spa-landing',
			SPA_LANDING_URL . 'assets/css/spa-landing.css',
			array( 'swiper' ),
			'0.1.0'
		);
		wp_enqueue_style(
			'spa-landing',
			SPA_LANDING_URL . 'assets/css/spa-landing-main.min.css',
			array( 'swiper' ),
			'0.1.0'
		);
		wp_enqueue_style(
			'spa-landing',
			SPA_LANDING_URL . 'assets/css/spa-core.min.css',
			array( 'swiper' ),
			'0.1.0'
		);

		wp_enqueue_script(
			'swiper',
			SPA_LANDING_URL . 'assets/vendor/swiper/swiper-bundle.min.js',
			array(),
			'11.0.0',
			true
		);

		wp_enqueue_script(
			'spa-landing',
			SPA_LANDING_URL . 'assets/js/spa-landing.js',
			array( 'swiper' ),
			'0.1.0',
			true
		);
	}
}
