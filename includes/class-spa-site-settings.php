<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SPA_Site_Settings {

	const OPTION_KEY = 'spa_site_settings_page_id';

	public function __construct() {
		add_action( 'init', array( $this, 'ensure_settings_page' ) );
		add_action( 'acf/init', array( $this, 'register_field_group' ) );
	}

	public function ensure_settings_page() {
		if ( get_option( self::OPTION_KEY ) ) {
			return;
		}

		$existing = get_page_by_path( 'site-settings' );
		if ( $existing ) {
			update_option( self::OPTION_KEY, $existing->ID );
			return;
		}

		$page_id = wp_insert_post( array(
			'post_title'   => 'Site Settings',
			'post_name'    => 'site-settings',
			'post_type'    => 'page',
			'post_status'  => 'private',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_option( self::OPTION_KEY, $page_id );
		}
	}

	public static function get_field_value( $name ) {
		$page_id = get_option( self::OPTION_KEY );
		if ( ! $page_id ) {
			return '';
		}
		if ( function_exists( 'get_field' ) ) {
			return get_field( $name, $page_id );
		}
		return get_post_meta( $page_id, $name, true );
	}

	public function register_field_group() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$page_id = get_option( self::OPTION_KEY );
		if ( ! $page_id ) {
			return;
		}

		acf_add_local_field_group( array(
			'key'      => 'group_spa_site_settings',
			'title'    => 'Site Settings',
			'fields'   => array(
				array(
					'key'   => 'field_spa_contact_email',
					'label' => 'Contact Email',
					'name'  => 'contact_email',
					'type'  => 'email',
				),
				array(
					'key'   => 'field_spa_contact_phone',
					'label' => 'Contact Phone',
					'name'  => 'contact_phone',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_spa_contact_address',
					'label' => 'Contact Address',
					'name'  => 'contact_address',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'   => 'field_spa_social_facebook',
					'label' => 'Facebook URL',
					'name'  => 'social_facebook',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_spa_social_instagram',
					'label' => 'Instagram URL',
					'name'  => 'social_instagram',
					'type'  => 'url',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page',
						'operator' => '==',
						'value'    => $page_id,
					),
				),
			),
		) );
	}
}
