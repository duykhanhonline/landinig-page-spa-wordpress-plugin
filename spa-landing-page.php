<?php
/**
 * Plugin Name: Spa Landing Page
 * Description: Standalone spa/wellness landing page (CPT, ACF fields, page template). Independent of the active theme.
 * Version: 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SPA_LANDING_PATH', plugin_dir_path( __FILE__ ) );
define( 'SPA_LANDING_URL', plugin_dir_url( __FILE__ ) );

require_once SPA_LANDING_PATH . 'includes/class-spa-admin-menu.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-settings.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-package-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-service-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-testimonial-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-hours-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-treatment-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-video-cpt.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-gallery-meta.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-hero-meta.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-offer-meta.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-site-settings.php';
require_once SPA_LANDING_PATH . 'includes/class-spa-frontend-assets.php';

new SPA_Admin_Menu();
new SPA_Settings();
new SPA_Package_CPT();
new SPA_Service_CPT();
new SPA_Testimonial_CPT();
new SPA_Hours_CPT();
new SPA_Treatment_CPT();
new SPA_Video_CPT();
new SPA_Gallery_Meta();
new SPA_Hero_Meta();
new SPA_Offer_Meta();
new SPA_Site_Settings();
new SPA_Frontend_Assets();

function spa_register_page_template( $templates ) {
	$templates['spa-landing-template.php'] = 'Spa Landing Page';
	return $templates;
}
add_filter( 'theme_page_templates', 'spa_register_page_template' );

function spa_load_page_template( $template ) {
	if ( is_page() && 'spa-landing-template.php' === get_page_template_slug() ) {
		$plugin_template = SPA_LANDING_PATH . 'templates/spa-landing.php';
		if ( file_exists( $plugin_template ) ) {
			return $plugin_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'spa_load_page_template', 99 );
