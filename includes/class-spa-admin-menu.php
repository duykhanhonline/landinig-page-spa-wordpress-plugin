<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Admin_Menu {

	const SLUG = 'landing-page-spa';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	public function register_menu() {
		add_menu_page(
			'Spa Landing Page',
			'Spa Landing Page',
			'edit_posts',
			self::SLUG,
			array( $this, 'render_page' ),
			'dashicons-flower',
			25
		);
	}

	public function render_page() {
		?>
		<div class="wrap">
			<h1>Spa Landing Page</h1>
			<p>Manage the content for the spa landing page using the submenus on the left: Services, Testimonials, Working Hours, and Packages.</p>
		</div>
		<?php
	}
}
