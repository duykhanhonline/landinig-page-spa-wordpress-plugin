<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Hours_CPT {

	const META_PREFIX = '_spa_hours_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_hours', array( $this, 'save_meta' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_hours', array(
			'labels' => array(
				'name'          => 'Working Hours',
				'singular_name' => 'Day',
				'add_new_item'  => 'Add New Day',
				'edit_item'     => 'Edit Day',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-hours' ),
			'show_in_rest'  => true,
		) );
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_hours_details',
			'Hours',
			array( $this, 'render_meta_box' ),
			'spa_hours',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_hours_save', 'spa_hours_nonce' );

		$open_time  = get_post_meta( $post->ID, self::META_PREFIX . 'open_time', true );
		$close_time = get_post_meta( $post->ID, self::META_PREFIX . 'close_time', true );
		?>
		<p class="description">Use the post title for the day name (e.g. "Monday"). Use Order (Page Attributes) to sort Monday&rarr;Sunday.</p>
		<p>
			<label for="spa_hours_open_time"><strong>Open time</strong></label><br>
			<input type="time" id="spa_hours_open_time" name="spa_hours_open_time" value="<?php echo esc_attr( $open_time ); ?>">
		</p>
		<p>
			<label for="spa_hours_close_time"><strong>Close time</strong></label><br>
			<input type="time" id="spa_hours_close_time" name="spa_hours_close_time" value="<?php echo esc_attr( $close_time ); ?>">
		</p>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_hours_nonce'] ) || ! wp_verify_nonce( $_POST['spa_hours_nonce'], 'spa_hours_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'open_time', isset( $_POST['spa_hours_open_time'] ) ? sanitize_text_field( $_POST['spa_hours_open_time'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'close_time', isset( $_POST['spa_hours_close_time'] ) ? sanitize_text_field( $_POST['spa_hours_close_time'] ) : '' );
	}
}
