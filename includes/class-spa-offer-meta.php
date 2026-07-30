<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Offer_Meta {

	const META_PREFIX = '_spa_offer_';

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
			'spa_offer_details',
			'Special Offer Banner',
			array( $this, 'render_meta_box' ),
			'page',
			'normal',
			'default'
		);
	}

	public function render_meta_box( $post ) {
		if ( ! $this->is_landing_page( $post ) ) {
			return;
		}

		wp_nonce_field( 'spa_offer_save', 'spa_offer_nonce' );

		$headline    = get_post_meta( $post->ID, self::META_PREFIX . 'headline', true );
		$description = get_post_meta( $post->ID, self::META_PREFIX . 'description', true );
		$cta_text    = get_post_meta( $post->ID, self::META_PREFIX . 'cta_text', true );
		$cta_link    = get_post_meta( $post->ID, self::META_PREFIX . 'cta_link', true );
		$bg_id       = get_post_meta( $post->ID, self::META_PREFIX . 'bg_id', true );
		$bg_url      = $bg_id ? wp_get_attachment_image_url( $bg_id, 'medium' ) : '';
		?>
		<p>
			<label for="spa_offer_headline"><strong>Headline</strong></label><br>
			<input type="text" id="spa_offer_headline" name="spa_offer_headline" value="<?php echo esc_attr( $headline ); ?>" class="large-text">
		</p>
		<p>
			<label for="spa_offer_description"><strong>Description</strong></label><br>
			<textarea id="spa_offer_description" name="spa_offer_description" rows="2" class="large-text"><?php echo esc_textarea( $description ); ?></textarea>
		</p>
		<p>
			<label for="spa_offer_cta_text"><strong>CTA text</strong></label><br>
			<input type="text" id="spa_offer_cta_text" name="spa_offer_cta_text" value="<?php echo esc_attr( $cta_text ); ?>" class="regular-text" placeholder="e.g. Claim Offer">
		</p>
		<p>
			<label for="spa_offer_cta_link"><strong>CTA link</strong></label><br>
			<input type="url" id="spa_offer_cta_link" name="spa_offer_cta_link" value="<?php echo esc_attr( $cta_link ); ?>" class="regular-text" placeholder="https://...">
		</p>
		<p>
			<strong>Background image (optional)</strong><br>
			<input type="hidden" id="spa_offer_bg_id" name="spa_offer_bg_id" value="<?php echo esc_attr( $bg_id ); ?>">
			<img id="spa_offer_bg_preview" src="<?php echo esc_url( $bg_url ); ?>" style="max-width:200px;max-height:120px;display:<?php echo $bg_url ? 'block' : 'none'; ?>;margin-bottom:8px;object-fit:cover;">
			<button type="button" class="button" id="spa_offer_bg_select">Select Image</button>
			<button type="button" class="button" id="spa_offer_bg_remove" style="display:<?php echo $bg_url ? 'inline-block' : 'none'; ?>;">Remove</button>
		</p>
		<script>
		( function( $ ) {
			var frame;
			$( '#spa_offer_bg_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Background Image', multiple: false } );
				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					$( '#spa_offer_bg_id' ).val( attachment.id );
					$( '#spa_offer_bg_preview' ).attr( 'src', attachment.url ).show();
					$( '#spa_offer_bg_remove' ).show();
				} );
				frame.open();
			} );
			$( '#spa_offer_bg_remove' ).on( 'click', function( e ) {
				e.preventDefault();
				$( '#spa_offer_bg_id' ).val( '' );
				$( '#spa_offer_bg_preview' ).hide();
				$( this ).hide();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_offer_nonce'] ) || ! wp_verify_nonce( $_POST['spa_offer_nonce'], 'spa_offer_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_PREFIX . 'headline', isset( $_POST['spa_offer_headline'] ) ? sanitize_text_field( $_POST['spa_offer_headline'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'description', isset( $_POST['spa_offer_description'] ) ? sanitize_textarea_field( $_POST['spa_offer_description'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'cta_text', isset( $_POST['spa_offer_cta_text'] ) ? sanitize_text_field( $_POST['spa_offer_cta_text'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'cta_link', isset( $_POST['spa_offer_cta_link'] ) ? esc_url_raw( $_POST['spa_offer_cta_link'] ) : '' );
		update_post_meta( $post_id, self::META_PREFIX . 'bg_id', isset( $_POST['spa_offer_bg_id'] ) ? absint( $_POST['spa_offer_bg_id'] ) : '' );
	}
}
