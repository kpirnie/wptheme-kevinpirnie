<?php
/**
 * Theme Services
 *
 * This registers our services and the block that displays them.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * Class KPT_Services
 *
 * Controls the services post type, fields, and block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Services {

    /**
     * init
     *
     * Add the services fields and hook up registration.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        add_action( 'init', array( $this, 'register_services' ) );

        // leave the native title, excerpt, and order with WordPress
        $framework = Loader::init( );
        if( $framework ) {
            $framework -> addMetaBox( array(
                'id'         => 'kpt_service_settings',
                'title'      => __( 'Service Options', 'kpt' ),
                'post_types' => array( 'kpt_service' ),
                'context'    => 'side',
                'fields'     => array(
                    array(
                        'id'          => 'service_sprite_icon',
                        'type'        => 'select',
                        'label'       => __( 'Sprite Icon', 'kpt' ),
                        'placeholder' => __( 'Use Media Library image', 'kpt' ),
                        'options'     => KPT_Icons::choices( ),
                    ),
                    array( 'id' => 'service_icon', 'type' => 'image', 'label' => __( 'Service Icon', 'kpt' ) ),
                    array( 'id' => 'service_link', 'type' => 'link', 'label' => __( 'Service Link', 'kpt' ) ),
                ),
            ) );
        }

    }

    /**
     * register_services
     *
     * Register the post type and its reusable block.
     *
     * @since 8.4
     * @access public
    */
    public function register_services( ) : void {

        register_post_type( 'kpt_service', array(
            'labels' => array(
                'name'          => __( 'Services', 'kpt' ),
                'singular_name' => __( 'Service', 'kpt' ),
                'add_new_item'  => __( 'Add New Service', 'kpt' ),
                'edit_item'     => __( 'Edit Service', 'kpt' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-admin-tools',
            'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
        ) );

        register_block_type( KPT_PATH . 'assets/js/blocks/services' );

    }

}
