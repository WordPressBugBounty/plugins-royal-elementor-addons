<?php
namespace WprAddons\Classes;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * WPR_Compare_Popup_Action setup
 *
 * @since 1.0
 */
class WPR_Compare_Popup_Action { 

    public function __construct() {
        add_action('wp_ajax_wpr_get_page_content', [$this, 'wpr_get_page_content']);
        add_action('wp_ajax_nopriv_wpr_get_page_content', [$this, 'wpr_get_page_content']);
        // add_action('rest_api_init', [$this, 'register_compare_custom_routes']);
    }
    
    // function register_compare_custom_routes() {
    //     register_rest_route('wpr-addons/v1', '/page-content/(?P<id>\d+)', array(
    //         'methods' => 'GET',
    //         'callback' => 'wpr_get_page_content'
    //     ));
    // }

    function wpr_get_page_content($request) {

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpr-addons-js' ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Security check failed.', 'wpr-addons' ),
			] );
		}

        $page_id = isset( $_POST['wpr_compare_page_id'] ) ? absint( wp_unslash( $_POST['wpr_compare_page_id'] ) ) : 0;
        $page    = $page_id ? get_post( $page_id ) : null;

        // Logged-out visitors can call this endpoint. Only the compare page chosen in
        // the plugin settings may be loaded, never an arbitrary post, topic, or reply.
        $compare_page_id = absint( get_option( 'wpr_compare_page' ) );
        $is_revision     = $page && ( 'revision' === $page->post_type || wp_is_post_revision( $page ) || wp_is_post_autosave( $page ) );

        if ( ! $page || ! $compare_page_id || $page_id !== $compare_page_id || $is_revision || 'page' !== $page->post_type || post_password_required( $page ) || 'publish' !== $page->post_status || ! is_post_type_viewable( $page->post_type ) ) {
            wp_send_json_error( [
                'message' => esc_html__( 'Security check failed.', 'wpr-addons' ),
            ] );
        }

        // $page_id = $request->get_param('id');

        // This endpoint only renders the Elementor compare page. Raw post_content
        // must not go through the_content, which runs every shortcode on it.
        if ( ! class_exists( '\Elementor\Plugin' ) || ! \Elementor\Plugin::$instance->db->is_built_with_elementor( $page_id ) ) {
            wp_send_json_error( [
                'message' => esc_html__( 'Security check failed.', 'wpr-addons' ),
            ] );
        }

        Utilities::enqueue_inner_template_assets( $page_id );
        $content = \Elementor\Plugin::$instance->frontend->get_builder_content( $page_id );
        wp_send_json_success( [ 'content' => $content, 'page_url' => get_page_link( $page_id ) ] );
        wp_die();
    }
}

new WPR_Compare_Popup_Action();