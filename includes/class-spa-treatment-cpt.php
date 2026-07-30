<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Treatment_CPT {

	const META_PREFIX = '_spa_treat_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_treatment', array( $this, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_treatment', array(
			'labels' => array(
				'name'          => 'Treatment Banners',
				'singular_name' => 'Treatment Banner',
				'add_new_item'  => 'Add New Treatment Banner',
				'edit_item'     => 'Edit Treatment Banner',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-treatment' ),
			'show_in_rest'  => true,
		) );
	}

	public function enqueue_media( $hook ) {
		global $post_type;
		if ( 'spa_treatment' === $post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			wp_enqueue_media();
		}
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_treatment_details',
			'Treatment Banner Details',
			array( $this, 'render_meta_box' ),
			'spa_treatment',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_treatment_save', 'spa_treatment_nonce' );

		$image_id  = get_post_meta( $post->ID, self::META_PREFIX . 'image_id', true );
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
		$link_url  = get_post_meta( $post->ID, self::META_PREFIX . 'link_url', true );
		?>
		<p>
			<strong>Banner image</strong><br>
			<input type="hidden" id="spa_treat_image_id" name="spa_treat_image_id" value="<?php echo esc_attr( $image_id ); ?>">
			<img id="spa_treat_image_preview" src="<?php echo esc_url( $image_url ); ?>" style="max-width:200px;max-height:120px;display:<?php echo $image_url ? 'block' : 'none'; ?>;margin-bottom:8px;object-fit:cover;">
			<button type="button" class="button" id="spa_treat_image_select">Select Image</button>
			<button type="button" class="button" id="spa_treat_image_remove" style="display:<?php echo $image_url ? 'inline-block' : 'none'; ?>;">Remove</button>
		</p>
		<p>
			<label for="spa_treat_link_url"><strong>Link URL</strong></label><br>
			<input type="url" id="spa_treat_link_url" name="spa_treat_link_url" value="<?php echo esc_attr( $link_url ); ?>" class="regular-text" placeholder="https://...">
		</p>
		<p class="description">Use the <strong>Order</strong> box (Page Attributes) to control which 3 show first.</p>
		<script>
		( function( $ ) {
			var frame;
			$( '#spa_treat_image_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Banner Image', multiple: false } );
				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					$( '#spa_treat_image_id' ).val( attachment.id );
					$( '#spa_treat_image_preview' ).attr( 'src', attachment.url ).show();
					$( '#spa_treat_image_remove' ).show();
				} );
				frame.open();
			} );
			$( '#spa_treat_image_remove' ).on( 'click', function( e ) {
				e.preventDefault();
				$( '#spa_treat_image_id' ).val( '' );
				$( '#spa_treat_image_preview' ).hide();
				$( this ).hide();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_treatment_nonce'] ) || ! wp_verify_nonce( $_POST['spa_treatment_nonce'], 'spa_treatment_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'image_id', isset( $_POST['spa_treat_image_id'] ) ? absint( $_POST['spa_treat_image_id'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'link_url', isset( $_POST['spa_treat_link_url'] ) ? esc_url_raw( $_POST['spa_treat_link_url'] ) : '' );
	}
}
