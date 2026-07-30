<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Video_CPT {

	const META_PREFIX = '_spa_video_';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_spa_video', array( $this, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media' ) );
	}

	public function register_post_type() {
		register_post_type( 'spa_video', array(
			'labels' => array(
				'name'          => 'Video Showcase',
				'singular_name' => 'Video Showcase',
				'add_new_item'  => 'Add Video Showcase',
				'edit_item'     => 'Edit Video Showcase',
			),
			'public'        => true,
			'show_in_menu'  => SPA_Admin_Menu::SLUG,
			'supports'      => array( 'title' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'spa-video' ),
			'show_in_rest'  => true,
		) );
	}

	public function enqueue_media( $hook ) {
		global $post_type;
		if ( 'spa_video' === $post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			wp_enqueue_media();
		}
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_video_details',
			'Video Showcase Details',
			array( $this, 'render_meta_box' ),
			'spa_video',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'spa_video_save', 'spa_video_nonce' );

		$thumb_id  = get_post_meta( $post->ID, self::META_PREFIX . 'thumb_id', true );
		$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';
		$vimeo_url = get_post_meta( $post->ID, self::META_PREFIX . 'vimeo_url', true );
		?>
		<p>
			<strong>Thumbnail image</strong><br>
			<input type="hidden" id="spa_video_thumb_id" name="spa_video_thumb_id" value="<?php echo esc_attr( $thumb_id ); ?>">
			<img id="spa_video_thumb_preview" src="<?php echo esc_url( $thumb_url ); ?>" style="max-width:200px;max-height:120px;display:<?php echo $thumb_url ? 'block' : 'none'; ?>;margin-bottom:8px;object-fit:cover;">
			<button type="button" class="button" id="spa_video_thumb_select">Select Image</button>
			<button type="button" class="button" id="spa_video_thumb_remove" style="display:<?php echo $thumb_url ? 'inline-block' : 'none'; ?>;">Remove</button>
		</p>
		<p>
			<label for="spa_video_vimeo_url"><strong>Vimeo video URL</strong></label><br>
			<input type="url" id="spa_video_vimeo_url" name="spa_video_vimeo_url" value="<?php echo esc_attr( $vimeo_url ); ?>" class="regular-text" placeholder="https://vimeo.com/123456789">
		</p>
		<p class="description">Only the most recently published Video Showcase entry is shown on the front end.</p>
		<script>
		( function( $ ) {
			var frame;
			$( '#spa_video_thumb_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Thumbnail Image', multiple: false } );
				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					$( '#spa_video_thumb_id' ).val( attachment.id );
					$( '#spa_video_thumb_preview' ).attr( 'src', attachment.url ).show();
					$( '#spa_video_thumb_remove' ).show();
				} );
				frame.open();
			} );
			$( '#spa_video_thumb_remove' ).on( 'click', function( e ) {
				e.preventDefault();
				$( '#spa_video_thumb_id' ).val( '' );
				$( '#spa_video_thumb_preview' ).hide();
				$( this ).hide();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_video_nonce'] ) || ! wp_verify_nonce( $_POST['spa_video_nonce'], 'spa_video_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'thumb_id', isset( $_POST['spa_video_thumb_id'] ) ? absint( $_POST['spa_video_thumb_id'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'vimeo_url', isset( $_POST['spa_video_vimeo_url'] ) ? esc_url_raw( $_POST['spa_video_vimeo_url'] ) : '' );
	}

	/**
	 * Extracts the numeric Vimeo video ID from a vimeo.com or player.vimeo.com URL.
	 */
	public static function get_vimeo_id( $url ) {
		if ( preg_match( '/vimeo\.com\/(?:video\/)?(\d+)/', (string) $url, $matches ) ) {
			return $matches[1];
		}
		return '';
	}
}
