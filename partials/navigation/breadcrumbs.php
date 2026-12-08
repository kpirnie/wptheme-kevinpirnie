<?php
/**
 * partials/navigation/breadcrumbs.php
 *
 * This renders the Yoast breadcrumb trail when it is available.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

if( function_exists( 'yoast_breadcrumb' ) ) {
    yoast_breadcrumb( '<nav class="site-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'kpt' ) . '">', '</nav>' );
}
