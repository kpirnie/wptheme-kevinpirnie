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

// nginx can pass a placeholder server name and an internal port behind the proxy
if( '_' === ( $_SERVER['SERVER_NAME'] ?? '' ) ) {
    $home_host = wp_parse_url( home_url( ), PHP_URL_HOST );
    if( $home_host ) {
        $_SERVER['SERVER_NAME'] = $home_host;
        $_SERVER['SERVER_PORT'] = is_ssl( ) ? '443' : '80';
    }
}

// fire up the theme
add_action( 'after_setup_theme', function ( ) {

    // pull in our autoloader
    require_once KPT_PATH . 'vendor/autoload.php';

    // initialize the theme
    $theme = new KPT( );
    $theme -> init( );

}, 999 );
