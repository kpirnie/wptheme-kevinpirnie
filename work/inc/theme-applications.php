<?php
/**
 * Theme Applications
 *
 * This registers our applications and the block that displays them.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * Class KPT_Applications
 *
 * Controls the applications post type, fields, and block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Applications {

    /**
     * init
     *
     * Add the applications fields and hook up registration.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        add_action( 'init', array( $this, 'register_applications' ) );

        // leave the native title, excerpt, order, and featured image with WordPress
        $framework = Loader::init( );
        if( $framework ) {
            $framework -> addMetaBox( array(
                'id'         => 'kpt_application_settings',
                'title'      => __( 'Application Options', 'kpt' ),
                'post_types' => array( 'kpt_application' ),
                'context'    => 'side',
                'fields'     => array(
                    array(
                        'id'          => 'application_sprite_icon',
                        'type'        => 'select',
                        'label'       => __( 'Sprite Icon', 'kpt' ),
                        'placeholder' => __( 'Use Media Library image', 'kpt' ),
                        'options'     => KPT_Icons::choices( ),
                    ),
                    array( 'id' => 'application_logo', 'type' => 'image', 'label' => __( 'Product Logo', 'kpt' ) ),
                    array( 'id' => 'application_link', 'type' => 'link', 'label' => __( 'Product Link', 'kpt' ) ),
                ),
            ) );
        }

    }

    /**
     * register_applications
     *
     * Register the post type and its reusable block.
     *
     * @since 8.4
     * @access public
    */
    public function register_applications( ) : void {

        register_post_type( 'kpt_application', array(
            'labels' => array(
                'name'          => __( 'Applications', 'kpt' ),
                'singular_name' => __( 'Application', 'kpt' ),
                'add_new_item'  => __( 'Add New Application', 'kpt' ),
                'edit_item'     => __( 'Edit Application', 'kpt' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-screenoptions',
            'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
        ) );

        register_block_type( KPT_PATH . 'assets/js/blocks/applications' );

    }

}
