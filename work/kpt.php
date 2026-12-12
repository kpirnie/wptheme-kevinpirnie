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

// pull in our field framework
use \KP\WPFieldFramework\Loader;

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

            // register the homepage hero settings
            $this -> add_home_hero_settings( );

            // pull in the shared sprite icons
            require_once KPT_PATH . 'work/inc/theme-icons.php';
            add_filter( 'nav_menu_item_title', array( 'KPT_Icons', 'social_menu_title' ), 10, 3 );
            add_filter( 'widget_nav_menu_args', array( 'KPT_Icons', 'footer_social_menu_args' ), 10, 3 );
            add_filter( 'nav_menu_item_title', array( 'KPT_Icons', 'primary_submenu_title' ), 10, 4 );
            add_filter( 'the_content', array( 'KPT_Icons', 'heading_icons' ), 20 );
            add_filter( 'widget_block_content', array( 'KPT_Icons', 'heading_icons' ), 20 );
            add_filter( 'widget_text_content', array( 'KPT_Icons', 'heading_icons' ), 20 );

            // fire up applications and their block
            require_once KPT_PATH . 'work/inc/theme-applications.php';
            ( new KPT_Applications( ) ) -> init( );

            // fire up services and their block
            require_once KPT_PATH . 'work/inc/theme-services.php';
            ( new KPT_Services( ) ) -> init( );

            // fire up the existing portfolio and its block
            require_once KPT_PATH . 'work/inc/theme-portfolio.php';
            ( new KPT_Portfolio( ) ) -> init( );

            // fire up the contact submissions and blocks
            require_once KPT_PATH . 'work/inc/theme-contact-form.php';
            ( new KPT_Contact_Form( ) ) -> init( );

            // fire up the resume page fields
            require_once KPT_PATH . 'work/inc/theme-resume.php';
            ( new KPT_Resume( ) ) -> init( );

            // register the page editor field and list column
            $this -> add_page_settings( );

            // add excerpt editing to the Posts list
            require_once KPT_PATH . 'work/inc/theme-quick-edit.php';
            ( new KPT_Quick_Edit( ) ) -> init( );

            // register the standalone article and social menu blocks
            add_action( 'init', function ( ) {
                register_block_type( KPT_PATH . 'assets/js/blocks/latest-articles' );
                register_block_type( KPT_PATH . 'assets/js/blocks/social-menu' );
            } );

            // fire up the existing calls to action
            require_once KPT_PATH . 'work/inc/theme-cta.php';
            ( new KPT_CTA( ) ) -> init( );

            // fire up the cookie consent controls
            require_once KPT_PATH . 'work/inc/theme-cookie-consent.php';
            ( new KPT_Cookie_Consent( ) ) -> init( );

            // fire up the existing footer widgets
            require_once KPT_PATH . 'work/inc/theme-widgets.php';
            ( new KPT_Widgets( ) ) -> add_sidebars( );

            // fire up the optional critical CSS controls
            require_once KPT_PATH . 'work/inc/theme-critical-css.php';
            ( new KPT_Critical_CSS( ) ) -> init( );

            // pull in the theme stylesheet
            add_action( 'wp_enqueue_scripts', function ( ) {
                // load the compiled theme stylesheet, or the authored rules before a build
                $stylesheet = is_file( KPT_PATH . 'assets/css/theme.min.css' ) ? 'assets/css/theme.min.css' : 'assets/css/theme.css';
                wp_enqueue_style( 'kpt_theme', get_template_directory_uri( ) . '/' . $stylesheet, array( ), (string) filemtime( KPT_PATH . $stylesheet ) );

                // pull in the menu controls
                wp_enqueue_script( 'kpt_navigation', get_template_directory_uri( ) . '/assets/js/navigation.js', array( ), (string) filemtime( KPT_PATH . 'assets/js/navigation.js' ), true );

                // pull in the copy control for code samples
                wp_enqueue_script( 'kpt_code', get_template_directory_uri( ) . '/assets/js/code.js', array( ), (string) filemtime( KPT_PATH . 'assets/js/code.js' ), true );
                wp_localize_script( 'kpt_code', 'kptCode', array(
                    'icon'     => KPT_Icons::sprite_url( ) . '#copy',
                    'label'    => __( 'Copy code', 'kpt' ),
                    'copied'   => __( 'Code copied.', 'kpt' ),
                    'fallback' => __( 'Code selected. Use your browser’s copy command.', 'kpt' ),
                ) );

            } );

        }

        /**
         * home_hero_defaults
         *
         * Hold the default homepage hero copy.
         *
         * @since 8.4
         * @access public
         * @return array The default copy.
        */
        public static function home_hero_defaults( ) : array {

            return array(
                'eyebrow' => __( 'Development · WordPress · DevOps', 'kpt' ),
                'heading' => __( 'Build. Secure.', 'kpt' ),
                'accent'  => __( 'Deploy.', 'kpt' ),
                'intro'   => __( 'Full-stack development, WordPress expertise, and infrastructure you can rely on. I build practical software, keep it running, and help others do the same.', 'kpt' ),
            );

        }

        /**
         * add_home_hero_settings
         *
         * Register the settings for the homepage hero.
         *
         * @since 8.4
         * @access private
        */
        private function add_home_hero_settings( ) : void {

            // fire up the framework and get our default copy
            $framework = Loader::init( );
            if( ! $framework ) {
                return;
            }
            $defaults = self::home_hero_defaults( );

            $framework -> addOptionsPage( array(
                'option_key'  => 'kpt_home_hero',
                'menu_slug'   => 'kpt-home-hero',
                'page_title'  => __( 'Homepage Hero', 'kpt' ),
                'menu_title'  => __( 'Homepage Hero', 'kpt' ),
                'parent_slug' => 'themes.php',
                'capability'  => 'manage_options',
                'sections'    => array(
                    'hero' => array(
                        'title'  => __( 'Hero', 'kpt' ),
                        'fields' => array(
                            array( 'id' => 'eyebrow', 'type' => 'text', 'label' => __( 'Eyebrow', 'kpt' ), 'default' => $defaults['eyebrow'] ),
                            array( 'id' => 'heading', 'type' => 'text', 'label' => __( 'Heading', 'kpt' ), 'default' => $defaults['heading'] ),
                            array( 'id' => 'accent', 'type' => 'text', 'label' => __( 'Highlighted heading text', 'kpt' ), 'default' => $defaults['accent'] ),
                            array( 'id' => 'intro', 'type' => 'textarea', 'label' => __( 'Introduction', 'kpt' ), 'default' => $defaults['intro'] ),
                            array( 'id' => 'portrait', 'type' => 'image', 'label' => __( 'Portrait', 'kpt' ) ),
                            array( 'id' => 'projects', 'type' => 'link', 'label' => __( 'Projects button', 'kpt' ) ),
                            array( 'id' => 'contact', 'type' => 'link', 'label' => __( 'Contact button', 'kpt' ) ),
                        ),
                    ),
                ),
            ) );

        }

        /**
         * add_page_settings
         *
         * Add the secondary title field and display it on the Pages list.
         * @since 8.4
         * @access private
        */
        private function add_page_settings( ) : void {

            // show the secondary title immediately after the selection checkbox
            add_filter( 'manage_page_posts_columns', function ( array $columns ) : array {
                $page_columns = array( );
                foreach( $columns as $key => $label ) {
                    $page_columns[$key] = $label;
                    if( 'cb' === $key ) {
                        $page_columns['sec_title'] = __( 'Title', 'kpt' );
                    }
                }

                return $page_columns;
            } );

            add_action( 'manage_page_posts_custom_column', function ( string $column, int $post_id ) : void {
                if( 'sec_title' === $column ) {
                    $secondary_title = get_post_meta( $post_id, 'page_secondary_title', true );
                    if( is_string( $secondary_title ) ) {
                        echo esc_html( $secondary_title );
                    }
                }
            }, 10, 2 );

            // keep the existing Page Options box and saved meta key
            $framework = Loader::init( );
            if( $framework ) {
                $framework -> addMetaBox( array(
                    'id'         => 'kpt_hero_settings',
                    'title'      => __( 'Page Options', 'kpt' ),
                    'post_types' => array( 'page' ),
                    'context'    => 'side',
                    'priority'   => 'high',
                    'fields'     => array(
                        array( 'id' => 'page_secondary_title', 'type' => 'text', 'label' => __( 'Secondary Title', 'kpt' ), 'description' => __( 'Shown in the Pages list.', 'kpt' ) ),
                    ),
                ) );
            }

        }

    }

}
