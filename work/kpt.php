<?php
/** 
 * Theme Class
 * 
 * This is the primary theme class file. It will be responsible for pulling together everything for us to use
 * 
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

if( ! class_exists( 'KPT' ) ) {

    /** 
     * Class KPT
     * 
     * The primary theme class
     * 
     * @since 8.4
     * @access public
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin Pirnie's Theme
     * 
    */
    class KPT {

        /**
         * init
         *
         * Initialize the theme supports, menus, and assets.
         *
         * @since 8.4
         * @access public
         */
        public function init( ) : void {

            // toss in our supports
            add_theme_support( 'title-tag' );
            add_theme_support( 'post-thumbnails' );
            add_image_size( 'hero', 1920, 350, true );
            add_theme_support( 'custom-logo' );
            add_theme_support( 'responsive-embeds' );
            add_theme_support( 'align-wide' );
            add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style' ) );

            // keep the existing menu locations
            register_nav_menus( array(
                'primary' => __( 'Primary Menu', 'kpt' ),
                'top'     => __( 'Top Header Menu', 'kpt' ),
                'social'  => __( 'Social Menu', 'kpt' ),
                'bottom'  => __( 'Footer Bottom Menu', 'kpt' ),
                'footer'  => __( 'Footer Menu', 'kpt' ),
            ) );

            // pull in the theme stylesheet
            add_action( 'wp_enqueue_scripts', function ( ) {
                $version = wp_get_theme( ) -> get( 'Version' );
                wp_enqueue_style( 'kpt_theme', get_stylesheet_uri( ), array( ), $version );

                // pull in the menu controls
                wp_enqueue_script( 'kpt_navigation', get_template_directory_uri( ) . '/assets/js/navigation.js', array( ), $version, true );

                // pull in the compiled utilities when they are available
                if( is_file( KPT_PATH . 'assets/css/theme.min.css' ) ) {
                    wp_enqueue_style( 'kpt_utilities', get_template_directory_uri( ) . '/assets/css/theme.min.css', array( 'kpt_theme' ), $version );
                }
            } );

        }

    }

}
