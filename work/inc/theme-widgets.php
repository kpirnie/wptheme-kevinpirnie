<?php
/**
 * Theme Widgets
 *
 * This restores the widget areas used by the site footer.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

/**
 * Class KPT_Widgets
 *
 * Registers the existing footer widget areas.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Widgets {

    /**
     * add_sidebars
     *
     * Add the theme's footer sidebars with their existing IDs.
     *
     * @since 8.4
     * @access public
    */
    public function add_sidebars( ) : void {

        add_action( 'widgets_init', function ( ) {

            // preserve the sidebar IDs so assigned widgets follow the redesign
            for( $column = 1; $column <= 3; $column++ ) {
                register_sidebar( array(
                    /* translators: %d is the footer column number. */
                    'name'          => sprintf( __( 'Footer Column %d', 'kpt' ), $column ),
                    'id'            => 'footer-' . $column,
                    'before_widget' => '<div id="%1$s" class="widget %2$s">',
                    'after_widget'  => '</div>',
                    'before_title'  => '<h2 class="widget-title">',
                    'after_title'   => '</h2>',
                ) );
            }

        } );

    }

}
