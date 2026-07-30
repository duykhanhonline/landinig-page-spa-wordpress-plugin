<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Testimonial_CPT {

	const META_PREFIX = '_spa_testi_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_testimonial', array( $this, 'save_meta' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_testimonial', array(
			'labels' => array(
				'name'          => 'Testimonials',
				'singular_name' => 'Testimonial',
				'add_new_item'  => 'Add New Testimonial',
				'edit_item'     => 'Edit Testimonial',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-testimonial' ),
			'show_in_rest'  => true,
		) );
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_testimonial_details',
			'Testimonial Details',
			array( $this, 'render_meta_box' ),
			'spa_testimonial',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_testimonial_save', 'spa_testimonial_nonce' );

		$quote       = get_post_meta( $post->ID, self::META_PREFIX . 'quote', true );
		$client_name = get_post_meta( $post->ID, self::META_PREFIX . 'client_name', true );
		?>
		<p class="description">Post title is used as an internal admin label only.</p>
		<p>
			<label for="spa_testi_quote"><strong>Quote</strong></label><br>
			<textarea id="spa_testi_quote" name="spa_testi_quote" rows="4" class="large-text"><?php echo esc_textarea( $quote ); ?></textarea>
		</p>
		<p>
			<label for="spa_testi_client_name"><strong>Client name</strong></label><br>
			<input type="text" id="spa_testi_client_name" name="spa_testi_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="regular-text">
		</p>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_testimonial_nonce'] ) || ! wp_verify_nonce( $_POST['spa_testimonial_nonce'], 'spa_testimonial_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'quote', isset( $_POST['spa_testi_quote'] ) ? sanitize_textarea_field( $_POST['spa_testi_quote'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'client_name', isset( $_POST['spa_testi_client_name'] ) ? sanitize_text_field( $_POST['spa_testi_client_name'] ) : '' );
	}
}
