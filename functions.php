<?php
/**
 * Theme Bootstrap
 *
 * This fires up the theme after WordPress is ready.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// setup our path
defined( 'KPT_PATH' ) || define( 'KPT_PATH', __DIR__ . '/' );

// fire up the theme
add_action( 'after_setup_theme', function ( ) {

    // pull in our autoloader
    require_once KPT_PATH . 'vendor/autoload.php';

    // initialize the theme
    $theme = new KPT( );
    $theme -> init( );

}, 999 );
