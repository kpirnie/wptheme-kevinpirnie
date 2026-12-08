<?php
/**
 * Theme Portfolio
 *
 * This registers the portfolio and the block that displays it.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * Class KPT_Portfolio
 *
 * Controls the existing portfolio post type, fields, and block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Portfolio {

    /**
     * init
     *
     * Add the portfolio fields and hook up registration.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        add_action( 'init', array( $this, 'register_portfolio' ) );

        // keep the image and client link columns on the portfolio list
        add_filter( 'manage_kpt_portfolio_posts_columns', function ( array $columns ) : array {
            $portfolio_columns = array( );
            foreach( $columns as $key => $label ) {
                $portfolio_columns[$key] = $label;
                if( 'cb' === $key ) {
                    $portfolio_columns['thumbnail'] = __( 'Image', 'kpt' );
                    $portfolio_columns['link_out']  = __( 'Link', 'kpt' );
                }
            }

            return $portfolio_columns;
        } );

        add_action( 'manage_kpt_portfolio_posts_custom_column', function ( string $column, int $post_id ) : void {
            if( 'thumbnail' === $column ) {
                echo get_the_post_thumbnail( $post_id, array( 125, 125 ) );
            } elseif( 'link_out' === $column ) {
                $link = get_post_meta( $post_id, 'portfolio_url', true );
                $url = esc_url( $link['url'] ?? '' );
                if( $url ) {
                    printf( '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>', esc_url( $url ), esc_html( $link['url'] ) );
                }
            }
        }, 10, 2 );

        // link back to the portfolio page in Yoast breadcrumbs
        add_filter( 'wpseo_breadcrumb_links', function ( array $links ) : array {
            if( is_singular( 'kpt_portfolio' ) && $links ) {
                $page = get_page_by_path( 'about-kevin-pirnie/wordpress-devops-portfolio' );
                if( $page instanceof WP_Post && 'publish' === $page -> post_status ) {
                    array_splice( $links, -1, 0, array( array(
                        'url'  => get_permalink( $page ),
                        'text' => __( 'My Portfolio', 'kpt' ),
                        'id'   => $page -> ID,
                    ) ) );
                }
            }

            return $links;
        } );

        // keep the image sizes used by existing portfolio blocks
        add_image_size( 'portfolio-featured', 800, 850, true );
        add_image_size( 'portfolio-grid', 400, 275, true );
        add_image_size( 'articlehead', 963, 385, true );
        add_image_size( 'articlelist', 520, 193, true );
        add_image_size( 'innerpage', 482, 397, true );

        $framework = Loader::init( );
        if( $framework ) {
            $framework -> addMetaBox( array(
                'id'         => 'kpt_portfolio_settings',
                'title'      => __( 'Portfolio Options', 'kpt' ),
                'post_types' => array( 'kpt_portfolio' ),
                'context'    => 'side',
                'priority'   => 'high',
                'fields'     => array(
                    array( 'id' => 'portfolio_url', 'type' => 'link', 'label' => __( 'Client Site URL', 'kpt' ) ),
                ),
            ) );
        }

    }

    /**
     * register_portfolio
     *
     * Register the portfolio post type and its existing block.
     *
     * @since 8.4
     * @access public
    */
    public function register_portfolio( ) : void {

        register_post_type( 'kpt_portfolio', array(
            'labels' => array(
                'name'          => __( 'Portfolio', 'kpt' ),
                'singular_name' => __( 'Portfolio Item', 'kpt' ),
                'add_new_item'  => __( 'Add New Item', 'kpt' ),
                'edit_item'     => __( 'Edit Item', 'kpt' ),
            ),
            'public'            => true,
            'show_in_rest'      => true,
            'show_in_nav_menus' => false,
            'menu_icon'         => 'dashicons-images-alt2',
            'supports'          => array( 'title', 'thumbnail', 'editor', 'editor-style', 'excerpt' ),
            'rewrite'           => array(
                'slug'       => 'about-kevin-pirnie/enterprise-web-solutions-and-portfolio',
                'with_front' => false,
            ),
        ) );

        register_block_type( KPT_PATH . 'assets/js/blocks/portfolio' );

    }

}
