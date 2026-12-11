<?php
/**
 * Theme Resume
 *
 * This registers the fields used by our resume template.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * Class KPT_Resume
 *
 * Controls the resume settings.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Resume {

    /**
     * init
     *
     * Add the resume fields when editing its page.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        // keep the print flag when WordPress or Yoast handles the request URL
        $register_print_query_var = static function ( array $vars ) : array {
            $vars[] = 'kpt_resume_print';
            return $vars;
        };
        add_filter( 'query_vars', $register_print_query_var );
        add_filter( 'Yoast\WP\SEO\allowlist_permalink_vars', $register_print_query_var );

        // wait until WordPress has the page being edited
        add_action( 'load-post.php', function ( ) {
            $post_id = absint( $_GET['post'] ?? $_POST['post_ID'] ?? 0 );
            $page = $post_id ? get_post( $post_id ) : null;
            if( ! $page || 'page' !== $page -> post_type || ! current_user_can( 'edit_post', $post_id ) ) {
                return;
            }

            // support the assigned template and the existing resume slug
            if( 'page-resume.php' !== get_page_template_slug( $page ) && 'resume' !== $page -> post_name ) {
                return;
            }

            $framework = Loader::init( );
            if( $framework ) {
                $framework -> addMetaBox( array(
                    'id'         => 'kpt_resume_settings',
                    'title'      => __( 'Resume Options', 'kpt' ),
                    'post_types' => array( 'page' ),
                    'fields'     => array(
                        array( 'id' => 'resume_contact_left', 'type' => 'wysiwyg', 'label' => __( 'Left Contact Details', 'kpt' ) ),
                        array( 'id' => 'resume_contact_right', 'type' => 'wysiwyg', 'label' => __( 'Right Contact Details', 'kpt' ) ),
                        array( 'id' => 'resume_pdf', 'type' => 'file', 'label' => __( 'Downloadable PDF', 'kpt' ) ),
                    ),
                ) );
            }
        } );

    }

}
