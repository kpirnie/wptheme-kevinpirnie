<?php
/**
 * Theme Icons
 *
 * This holds the icons that can be selected from our SVG sprite.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

/**
 * Class KPT_Icons
 *
 * Provides the icon choices and renders the selected symbol.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Icons {

    /**
     * choices
     *
     * Get the sprite icons available to the editor.
     *
     * @since 8.4
     * @access public
     * @return array Icon IDs and their labels.
    */
    public static function choices( ) : array {

        return array(
            'code'     => __( 'Code', 'kpt' ),
            'layers'   => __( 'Layers', 'kpt' ),
            'shield'   => __( 'Shield', 'kpt' ),
            'server'   => __( 'Server', 'kpt' ),
            'compare'  => __( 'Compare', 'kpt' ),
            'video'    => __( 'Video', 'kpt' ),
            'terminal' => __( 'Terminal', 'kpt' ),
            'tools'    => __( 'Tools', 'kpt' ),
        );

    }

    /**
     * render
     *
     * Render an icon from our sprite or fall back to the existing image.
     *
     * @since 8.4
     * @access public
     * @param string $icon The selected sprite icon ID.
     * @param int $image_id The optional Media Library attachment ID.
     * @return string Icon markup, if available.
    */
    public static function render( string $icon, int $image_id ) : string {

        // use the sprite only when the selected symbol exists
        if( isset( self::choices( )[$icon] ) ) {
            $source = get_template_directory_uri( ) . '/assets/images/icons.svg#' . $icon;

            return sprintf(
                '<svg class="kpt-sprite-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><use href="%s"></use></svg>',
                esc_url( $source )
            );
        }

        return $image_id ? wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => '' ) ) : '';

    }

}
