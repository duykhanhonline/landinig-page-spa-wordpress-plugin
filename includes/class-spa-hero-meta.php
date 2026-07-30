<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Hero_Meta {

	const META_PREFIX = '_spa_hero_';

	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_page', array( $this, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media' ) );
	}

	private function is_landing_page( $post ) {
		return $post && 'spa-landing-template.php' === get_page_template_slug( $post );
	}

	public function enqueue_media( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		global $post;
		if ( $this->is_landing_page( $post ) ) {
			wp_enqueue_media();
		}
	}

	public function add_meta_box() {
		add_meta_box(
			'spa_hero_details',
			'Hero Section',
			array( $this, 'render_meta_box' ),
			'page',
			'normal',
			'high'
		);
	}

	public function render_meta_box( $post ) {
		if ( ! $this->is_landing_page( $post ) ) {
			return;
		}

		wp_nonce_field( 'spa_hero_save', 'spa_hero_nonce' );

		$headline    = get_post_meta( $post->ID, self::META_PREFIX . 'headline', true );
		$subheadline = get_post_meta( $post->ID, self::META_PREFIX . 'subheadline', true );
		$bg_id       = get_post_meta( $post->ID, self::META_PREFIX . 'bg_id', true );
		$bg_url      = $bg_id ? wp_get_attachment_image_url( $bg_id, 'large' ) : '';
		?>
		<p>
			<label for="spa_hero_headline"><strong>Headline</strong></label><br>
			<input type="text" id="spa_hero_headline" name="spa_hero_headline" value="<?php echo esc_attr( $headline ); ?>" class="large-text">
		</p>
		<p>
			<label for="spa_hero_subheadline"><strong>Subheadline</strong></label><br>
			<input type="text" id="spa_hero_subheadline" name="spa_hero_subheadline" value="<?php echo esc_attr( $subheadline ); ?>" class="large-text">
		</p>
		<p>
			<strong>Background image</strong><br>
			<input type="hidden" id="spa_hero_bg_id" name="spa_hero_bg_id" value="<?php echo esc_attr( $bg_id ); ?>">
			<img id="spa_hero_bg_preview" src="<?php echo esc_url( $bg_url ); ?>" style="max-width:200px;max-height:120px;display:<?php echo $bg_url ? 'block' : 'none'; ?>;margin-bottom:8px;object-fit:cover;">
			<button type="button" class="button" id="spa_hero_bg_select">Select Image</button>
			<button type="button" class="button" id="spa_hero_bg_remove" style="display:<?php echo $bg_url ? 'inline-block' : 'none'; ?>;">Remove</button>
		</p>
		<script>
		( function( $ ) {
			var frame;
			$( '#spa_hero_bg_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Background Image', multiple: false } );
				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					$( '#spa_hero_bg_id' ).val( attachment.id );
					$( '#spa_hero_bg_preview' ).attr( 'src', attachment.url ).show();
					$( '#spa_hero_bg_remove' ).show();
				} );
				frame.open();
			} );
			$( '#spa_hero_bg_remove' ).on( 'click', function( e ) {
				e.preventDefault();
				$( '#spa_hero_bg_id' ).val( '' );
				$( '#spa_hero_bg_preview' ).hide();
				$( this ).hide();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_hero_nonce'] ) || ! wp_verify_nonce( $_POST['spa_hero_nonce'], 'spa_hero_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'headline', isset( $_POST['spa_hero_headline'] ) ? sanitize_text_field( $_POST['spa_hero_headline'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'subheadline', isset( $_POST['spa_hero_subheadline'] ) ? sanitize_text_field( $_POST['spa_hero_subheadline'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'bg_id', isset( $_POST['spa_hero_bg_id'] ) ? absint( $_POST['spa_hero_bg_id'] ) : '' );
	}
}
