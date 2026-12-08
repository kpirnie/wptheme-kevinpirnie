<?php
/**
 * Theme CTAs
 *
 * This registers the existing CTA records and their display block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * Class KPT_CTA
 *
 * Controls the CTA post type, fields, and block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_CTA {

    /**
     * init
     *
     * Add the CTA fields and hook up registration.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        add_action( 'init', array( $this, 'register_ctas' ) );

        // keep the existing Meta Box and button fields
        $framework = Loader::init( );
        if( $framework ) {
            $framework -> addMetaBox( array(
                'id'         => 'kpt_cta_settings',
                'title'      => __( 'CTA Options', 'kpt' ),
                'post_types' => array( 'kpt_cta' ),
                'context'    => 'side',
                'priority'   => 'high',
                'fields'     => array(
                    array(
                        'id'           => 'cta_buttons',
                        'type'         => 'repeater',
                        'label'        => __( 'Buttons', 'kpt' ),
                        'button_label' => __( 'Add Button', 'kpt' ),
                        'row_label'    => __( 'Button', 'kpt' ),
                        'collapsed'    => true,
                        'sortable'     => true,
                        'fields'       => array(
                            array(
                                'id'      => 'cta_button_type',
                                'type'    => 'select',
                                'label'   => __( 'Type', 'kpt' ),
                                'options' => array(
                                    1 => __( 'Primary', 'kpt' ),
                                    2 => __( 'Secondary', 'kpt' ),
                                    3 => __( 'Plain', 'kpt' ),
                                ),
                            ),
                            array(
                                'id'    => 'cta_button_link',
                                'type'  => 'link',
                                'label' => __( 'Link', 'kpt' ),
                            ),
                        ),
                    ),
                ),
            ) );
        }

        // keep the featured image visible in the CTA list
        add_filter( 'manage_kpt_cta_posts_columns', function ( array $columns ) : array {
            $cta_columns = array( );
            foreach( $columns as $key => $label ) {
                $cta_columns[$key] = $label;
                if( 'cb' === $key ) {
                    $cta_columns['thumbnail'] = __( 'Image', 'kpt' );
                }
            }
            return $cta_columns;
        } );

        add_action( 'manage_kpt_cta_posts_custom_column', function ( string $column, int $post_id ) : void {
            if( 'thumbnail' === $column ) {
                echo get_the_post_thumbnail( $post_id, array( 125, 125 ) );
            }
        }, 10, 2 );

    }

    /**
     * register_ctas
     *
     * Register the reusable CTA records and block.
     *
     * @since 8.4
     * @access public
    */
    public function register_ctas( ) : void {

        register_post_type( 'kpt_cta', array(
            'labels' => array(
                'name'          => __( 'Calls to Action', 'kpt' ),
                'singular_name' => __( 'Call to Action', 'kpt' ),
                'add_new_item'  => __( 'Add New CTA', 'kpt' ),
                'edit_item'     => __( 'Edit CTA', 'kpt' ),
                'menu_name'     => __( 'CTAs', 'kpt' ),
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-megaphone',
            'supports'     => array( 'title', 'thumbnail', 'editor', 'editor-style' ),
        ) );

        register_block_type( KPT_PATH . 'assets/js/blocks/cta' );

    }

}
