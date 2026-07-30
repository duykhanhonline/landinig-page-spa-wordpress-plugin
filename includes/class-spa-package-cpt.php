<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Package_CPT {

	const META_PREFIX = '_spa_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_package', array( $this, 'save_meta' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_package', array(
			'labels' => array(
				'name'          => 'Packages',
				'singular_name' => 'Package',
				'add_new_item'  => 'Add New Package',
				'edit_item'     => 'Edit Package',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-package' ),
			'show_in_rest'  => true,
		) );
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_package_details',
			'Package Details',
			array( $this, 'render_meta_box' ),
			'spa_package',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_package_save', 'spa_package_nonce' );

		$price         = get_post_meta( $post->ID, self::META_PREFIX . 'price', true );
		$billing_label = get_post_meta( $post->ID, self::META_PREFIX . 'billing_label', true );
		$features      = get_post_meta( $post->ID, self::META_PREFIX . 'features', true );
		$is_popular    = get_post_meta( $post->ID, self::META_PREFIX . 'is_popular', true );
		$cta_text      = get_post_meta( $post->ID, self::META_PREFIX . 'cta_text', true );
		$cta_link      = get_post_meta( $post->ID, self::META_PREFIX . 'cta_link', true );
		?>
		<p>
			<label for="spa_price"><strong>Price</strong></label><br>
			<input type="number" step="0.01" id="spa_price" name="spa_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text">
		</p>
		<p>
			<label for="spa_billing_label"><strong>Billing label</strong></label><br>
			<input type="text" id="spa_billing_label" name="spa_billing_label" value="<?php echo esc_attr( $billing_label ); ?>" class="regular-text" placeholder="e.g. per day">
		</p>
		<p>
			<label for="spa_features"><strong>Features</strong> (one per line)</label><br>
			<textarea id="spa_features" name="spa_features" rows="5" class="large-text"><?php echo esc_textarea( $features ); ?></textarea>
		</p>
		<p>
			<label>
				<input type="checkbox" id="spa_is_popular" name="spa_is_popular" value="1" <?php checked( $is_popular, '1' ); ?>>
				<strong>Mark as Popular</strong>
			</label>
		</p>
		<p>
			<label for="spa_cta_text"><strong>CTA text</strong></label><br>
			<input type="text" id="spa_cta_text" name="spa_cta_text" value="<?php echo esc_attr( $cta_text ); ?>" class="regular-text" placeholder="e.g. Learn More">
		</p>
		<p>
			<label for="spa_cta_link"><strong>CTA link</strong></label><br>
			<input type="url" id="spa_cta_link" name="spa_cta_link" value="<?php echo esc_attr( $cta_link ); ?>" class="regular-text" placeholder="https://...">
		</p>
		<p class="description">Use the <strong>Order</strong> box (Page Attributes) to control display order.</p>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_package_nonce'] ) || ! wp_verify_nonce( $_POST['spa_package_nonce'], 'spa_package_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'price', isset( $_POST['spa_price'] ) ? floatval( $_POST['spa_price'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'billing_label', isset( $_POST['spa_billing_label'] ) ? sanitize_text_field( $_POST['spa_billing_label'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'features', isset( $_POST['spa_features'] ) ? sanitize_textarea_field( $_POST['spa_features'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'is_popular', isset( $_POST['spa_is_popular'] ) ? '1' : '0' );
		update_post_meta( $post_id, self::META_PREFIX . 'cta_text', isset( $_POST['spa_cta_text'] ) ? sanitize_text_field( $_POST['spa_cta_text'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'cta_link', isset( $_POST['spa_cta_link'] ) ? esc_url_raw( $_POST['spa_cta_link'] ) : '' );
	}
}
