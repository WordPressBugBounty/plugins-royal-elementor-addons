<?php
namespace WprAddons\Classes\Modules\Forms;

use Elementor\Utils;
use Elementor\Group_Control_Image_Size;
use WprAddons\Classes\Utilities;


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * WPR_Form_Builder_Submissions setup
 *
 * @since 3.4.6
 */

 class WPR_Form_Builder_Submissions {

    public function __construct() {
        add_action('wp_ajax_wpr_form_builder_submissions' , [$this, 'add_to_submissions']);
        add_action('wp_ajax_nopriv_wpr_form_builder_submissions',[$this, 'add_to_submissions']);
        add_action('save_post_wpr_submissions', [$this, 'update_submissions_post_meta']);
        add_action('edit_form_top', [$this, 'render_submission_changes_nonce']);
    }

    public function add_to_submissions() {

        $nonce = $_POST['nonce'];

        if ( !wp_verify_nonce( $nonce, 'wpr-addons-js' ) || !wpr_fs()->can_use_premium_code() ) {
            return; // Get out of here, the nonce is rotten!
        }

        $new = [
            'post_status' => 'publish',
            'post_type' => 'wpr_submissions'
        ];
        
        $post_id = wp_insert_post( $new );

        foreach ($_POST['form_content'] as $key => $value ) {
            // update_post_meta($post_id, $key, [$value[0], $value[1], $value[2]]);

            if ( ! is_array( $value ) || ! isset( $value[0], $value[1], $value[2] ) ) {
                continue;
            }

            $safe_key = sanitize_key( $key );
            if ( ! $this->is_allowed_submission_field_key( $safe_key ) ) {
                continue;
            }

            $type  = sanitize_key( $value[0] );
            $label = $this->wpr_sanitize_form_field( $type, $value[1] );
            $input = sanitize_text_field( $value[2] );

            update_post_meta(
                $post_id,
                $safe_key,
                [ $type, $label, $input ]
            );
        }

        $sanitized_form_name = sanitize_text_field($_POST['form_name']);
        $sanitized_form_id = sanitize_text_field($_POST['form_id']);
        $sanitized_form_page = sanitize_text_field($_POST['form_page']);
        $sanitized_form_page_id = sanitize_text_field($_POST['form_page_id']);
    
        update_post_meta($post_id, 'wpr_form_name', $sanitized_form_name);
        update_post_meta($post_id, 'wpr_form_id', $sanitized_form_id);
        update_post_meta($post_id, 'wpr_form_page', $sanitized_form_page);
        update_post_meta($post_id, 'wpr_form_page_id', $sanitized_form_page_id);
        update_post_meta($post_id, 'wpr_user_agent', sanitize_textarea_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ));
        update_post_meta($post_id, 'wpr_user_ip', Utilities::get_client_ip());

        // One-time secret for updating submission action meta (see WPR_Actions_Status); not guessable per post_id.
        $submission_action_secret = '';
        if ( $post_id ) {
            $submission_action_secret = bin2hex( random_bytes( 32 ) );
            update_post_meta( $post_id, '_wpr_submission_action_secret', $submission_action_secret );
        }
        
        if( $post_id ) {
            wp_send_json_success(array(
                'action' => 'wpr_form_builder_submissions',
                'post_id' => $post_id,
                'submission_secret' => $submission_action_secret,
                'message' => esc_html__('Submission created successfully', 'wpr-addons'),
				'status' => 'success',
                'content' => $_POST['form_content']
            ));
        } else {
            wp_send_json_success(array(
                'action' => 'wpr_form_builder_submissions',
                'post_id' => $post_id,
                'message' => esc_html__('Submit action failed', 'wpr-addons'),
				'status' => 'error'
            ));
        }
    }
    
    /**
     * Nonce for the submissions editor. Printed only for administrators, and only on this post type.
     *
     * @param \WP_Post $post Post being edited.
     */
    public function render_submission_changes_nonce( $post ) {
        if ( ! $post instanceof \WP_Post || 'wpr_submissions' !== $post->post_type ) {
            return;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        wp_nonce_field( 'wpr_submission_changes_' . $post->ID, 'wpr_submission_changes_nonce' );
    }

    public function update_submissions_post_meta( $post_id ) {
        $post_id = (int) $post_id;

        if ( $post_id <= 0 || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
            return;
        }

        if ( 'wpr_submissions' !== get_post_type( $post_id ) ) {
            return;
        }

        if ( ! isset( $_POST['wpr_submission_changes'] ) || '' === $_POST['wpr_submission_changes'] ) {
            return;
        }

        $nonce = isset( $_POST['wpr_submission_changes_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wpr_submission_changes_nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $nonce, 'wpr_submission_changes_' . $post_id ) ) {
            return;
        }

        if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $raw_changes = wp_unslash( $_POST['wpr_submission_changes'] );
        if ( ! is_string( $raw_changes ) || '' === $raw_changes ) {
            return;
        }

        $changes = json_decode( $raw_changes, true );
        if ( ! is_array( $changes ) ) {
            return;
        }

        foreach ( $changes as $key => $value ) {
            $safe_key = sanitize_key( $key );

            if ( ! $this->is_allowed_submission_field_key( $safe_key ) ) {
                continue;
            }

            if ( ! metadata_exists( 'post', $post_id, $safe_key ) ) {
                continue;
            }

            if ( ! current_user_can( 'edit_post_meta', $post_id, $safe_key ) ) {
                continue;
            }

            update_post_meta( $post_id, $safe_key, $this->sanitize_submission_change_value( $value ) );
        }
    }

    /**
     * Submission field keys created by the form builder (form-field-* ids, stored after sanitize_key).
     *
     * @param string $key Sanitized meta key.
     */
    private function is_allowed_submission_field_key( $key ) {
        if ( ! is_string( $key ) || '' === $key || '_' === $key[0] ) {
            return false;
        }

        if ( is_protected_meta( $key, 'post' ) ) {
            return false;
        }

        return 1 === preg_match( '/^form_field-[a-z0-9_\-]+$/', $key );
    }

    /**
     * @param mixed $value Request value for one submission field.
     * @return mixed
     */
    private function sanitize_submission_change_value( $value ) {
        if ( is_array( $value ) ) {
            $sanitized = [];
            foreach ( $value as $item_key => $item ) {
                $sanitized[ $item_key ] = $this->sanitize_submission_change_value( $item );
            }
            return $sanitized;
        }

        if ( is_bool( $value ) || is_int( $value ) || is_float( $value ) ) {
            return $value;
        }

        if ( is_string( $value ) ) {
            return sanitize_text_field( $value );
        }

        return '';
    }
    
    public function wpr_sanitize_form_field( $type, $value ) {
        // if ( is_array( $value ) ) {
        //     return array_map( function( $item ) use ( $type ) {
        //         return $this->wpr_sanitize_form_field( $type, $item );
        //     }, $value );
        // }

        switch ( $type ) {

            case 'email':
                return sanitize_email( $value );

            case 'url':
                return esc_url_raw( $value );

            case 'file':
                if ( is_array( $value ) ) {
                    return array_map( 'esc_url_raw', $value );
                } else {
                    return esc_url_raw( $value );
                }

            case 'number':
                return is_numeric( $value ) ? $value + 0 : '';

            case 'tel':
                return preg_replace( '/[^0-9+\-\s\(\)]/', '', $value );

            case 'textarea':
                return sanitize_textarea_field( $value );

            case 'radio':
            case 'checkbox':
                if ( is_array( $value ) ) {
                    return array_map( function( $item ) use ( $type ) {
                        return $this->wpr_sanitize_form_field( $type, $item );
                    }, $value );
                }

            case 'html':
                return wp_kses_post( $value ); // VERY IMPORTANT

            case 'hidden':
            case 'password':
            case 'text':
            case 'date':
            case 'time':
            case 'select':
            default:
                return sanitize_text_field( $value );
        }
    }

 }

 new WPR_Form_Builder_Submissions();