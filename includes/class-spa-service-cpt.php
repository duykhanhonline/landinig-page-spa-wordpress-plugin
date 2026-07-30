<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Service_CPT {

	const META_PREFIX = '_spa_svc_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_service', array( $this, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_service', array(
			'labels' => array(
				'name'          => 'Services',
				'singular_name' => 'Service',
				'add_new_item'  => 'Add New Service',
				'edit_item'     => 'Edit Service',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-service' ),
			'show_in_rest'  => true,
		) );
	}

	public function enqueue_media( $hook ) {
		global $post_type;
		if ( 'spa_service' === $post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			wp_enqueue_media();
		}
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_service_details',
			'Service Details',
			array( $this, 'render_meta_box' ),
			'spa_service',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_service_save', 'spa_service_nonce' );

		$description = get_post_meta( $post->ID, self::META_PREFIX . 'description', true );
		$price_from  = get_post_meta( $post->ID, self::META_PREFIX . 'price_from', true );
		$icon_id     = get_post_meta( $post->ID, self::META_PREFIX . 'icon_id', true );
		$icon_url    = $icon_id ? wp_get_attachment_image_url( $icon_id, 'thumbnail' ) : '';
		?>
		<p>
			<label for="spa_svc_description"><strong>Description</strong></label><br>
			<textarea id="spa_svc_description" name="spa_svc_description" rows="3" class="large-text"><?php echo esc_textarea( $description ); ?></textarea>
		</p>
		<p>
			<label for="spa_svc_price_from"><strong>Price from</strong></label><br>
			<input type="number" step="0.01" id="spa_svc_price_from" name="spa_svc_price_from" value="<?php echo esc_attr( $price_from ); ?>" class="regular-text">
		</p>
		<p>
			<strong>Icon</strong><br>
			<input type="hidden" id="spa_svc_icon_id" name="spa_svc_icon_id" value="<?php echo esc_attr( $icon_id ); ?>">
			<img id="spa_svc_icon_preview" src="<?php echo esc_url( $icon_url ); ?>" style="max-width:80px;max-height:80px;display:<?php echo $icon_url ? 'block' : 'none'; ?>;margin-bottom:8px;">
			<button type="button" class="button" id="spa_svc_icon_select">Select Icon</button>
			<button type="button" class="button" id="spa_svc_icon_remove" style="display:<?php echo $icon_url ? 'inline-block' : 'none'; ?>;">Remove</button>
		</p>
		<script>
		( function( $ ) {
			var frame;
			$( '#spa_svc_icon_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Icon', multiple: false } );
				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					$( '#spa_svc_icon_id' ).val( attachment.id );
					$( '#spa_svc_icon_preview' ).attr( 'src', attachment.url ).show();
					$( '#spa_svc_icon_remove' ).show();
				} );
				frame.open();
			} );
			$( '#spa_svc_icon_remove' ).on( 'click', function( e ) {
				e.preventDefault();
				$( '#spa_svc_icon_id' ).val( '' );
				$( '#spa_svc_icon_preview' ).hide();
				$( this ).hide();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_service_nonce'] ) || ! wp_verify_nonce( $_POST['spa_service_nonce'], 'spa_service_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'description', isset( $_POST['spa_svc_description'] ) ? sanitize_textarea_field( $_POST['spa_svc_description'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'price_from', isset( $_POST['spa_svc_price_from'] ) ? floatval( $_POST['spa_svc_price_from'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'icon_id', isset( $_POST['spa_svc_icon_id'] ) ? absint( $_POST['spa_svc_icon_id'] ) : '' );
	}
}
