<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Settings {

	const OPTION_KEY = 'spa_autorotate_testimonials';
	const SLUG        = 'spa-landing-settings';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_submenu' ) );
	}

	public static function is_autorotate_enabled() {
		return '1' === get_option( self::OPTION_KEY, '1' );
	}

	public function register_submenu() {
		add_submenu_page(
			SPA_Admin_Menu::SLUG,
			'Settings',
			'Settings',
			'manage_options',
			self::SLUG,
			array( $this, 'render_page' )
		);
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['spa_settings_nonce'] ) && wp_verify_nonce( $_POST['spa_settings_nonce'], 'spa_settings_save' ) ) {
			update_option( self::OPTION_KEY, isset( $_POST['spa_autorotate'] ) ? '1' : '0' );
			echo '<div class="notice notice-success"><p>Settings saved.</p></div>';
		}

		$enabled = self::is_autorotate_enabled();
		?>
		<div class="wrap">
			<h1>Spa Landing Page Settings</h1>
			<form method="post">
				<?php wp_nonce_field( 'spa_settings_save', 'spa_settings_nonce' ); ?>
				<table class="form-table">
					<tr>
						<th scope="row">Testimonials slider</th>
						<td>
							<label>
								<input type="checkbox" name="spa_autorotate" value="1" <?php checked( $enabled ); ?>>
								Auto-rotate testimonials
							</label>
							<p class="description">When off, visitors can still navigate with the Prev/Next arrows, but slides won't advance automatically.</p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
