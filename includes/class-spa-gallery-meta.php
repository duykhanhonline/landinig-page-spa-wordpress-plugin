<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Gallery_Meta {

	const META_KEY = '_spa_gallery_ids';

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
			'spa_gallery_details',
			'Photo Gallery',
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

		wp_nonce_field( 'spa_gallery_save', 'spa_gallery_nonce' );

		$ids = get_post_meta( $post->ID, self::META_KEY, true );
		$ids = $ids ? array_map( 'absint', explode( ',', $ids ) ) : array();
		?>
		<input type="hidden" id="spa_gallery_ids" name="spa_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
		<div id="spa_gallery_preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;">
			<?php foreach ( $ids as $id ) : ?>
				<img src="<?php echo esc_url( wp_get_attachment_image_url( $id, 'thumbnail' ) ); ?>" data-id="<?php echo esc_attr( $id ); ?>" style="width:80px;height:80px;object-fit:cover;">
			<?php endforeach; ?>
		</div>
		<button type="button" class="button" id="spa_gallery_select">Select Images</button>
		<script>
		( function( $ ) {
			var frame;
			function renderPreview( ids ) {
				var $preview = $( '#spa_gallery_preview' );
				$preview.empty();
				ids.forEach( function( attachment ) {
					$preview.append( $( '<img>' ).attr( 'src', attachment.url ).attr( 'data-id', attachment.id ).css( { width: '80px', height: '80px', objectFit: 'cover' } ) );
				} );
			}
			$( '#spa_gallery_select' ).on( 'click', function( e ) {
				e.preventDefault();
				if ( frame ) { frame.open(); return; }
				frame = wp.media( { title: 'Select Gallery Images', multiple: 'add' } );
				frame.on( 'select', function() {
					var selection = frame.state().get( 'selection' ).toJSON();
					var ids = selection.map( function( a ) { return a.id; } );
					$( '#spa_gallery_ids' ).val( ids.join( ',' ) );
					renderPreview( selection );
				} );
				frame.open();
			} );
		} )( jQuery );
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['spa_gallery_nonce'] ) || ! wp_verify_nonce( $_POST['spa_gallery_nonce'], 'spa_gallery_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['spa_gallery_ids'] ) ? sanitize_text_field( $_POST['spa_gallery_ids'] ) : '';
		$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
		update_post_meta( $post_id, self::META_KEY, implode( ',', $ids ) );
	}
}
