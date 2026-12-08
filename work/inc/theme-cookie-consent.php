<?php
/**
 * Theme Cookie Consent
 *
 * This sets the consent defaults and clears cookies after a decline.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

/**
 * Class KPT_Cookie_Consent
 *
 * Controls the consent notice and the existing cookie cleanup.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Cookie_Consent {

    /**
     * init
     *
     * Hook up the consent controls before analytics and sharing scripts load.
     *
     * @since 8.4
     * @access public
    */
    public function init( ) : void {

        add_action( 'init', array( $this, 'schedule_cookie_cleanup' ), 0 );

        // set consent defaults before any plugin outputs its tracking tags
        add_action( 'wp_head', function ( ) {
            get_template_part( 'partials/content/consent-defaults' );
        }, 0 );

        add_action( 'wp_enqueue_scripts', function ( ) {
            $assets = get_template_directory_uri( ) . '/assets/';
            $version = wp_get_theme( ) -> get( 'Version' );
            wp_enqueue_style( 'kpt-cookie-consent', $assets . 'css/cookie-consent.css', array( ), $version );
            wp_enqueue_script( 'kpt-cookie-consent', $assets . 'js/cookie-consent.js', array( ), $version, true );
        } );

    }

    /**
     * schedule_cookie_cleanup
     *
     * Clear cookies set on frontend requests after a visitor declines.
     *
     * @since 8.4
     * @access public
    */
    public function schedule_cookie_cleanup( ) : void {

        // leave the admin and login alone, and only act on a decline
        if( is_admin( ) || 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) || 'declined' !== ( $_COOKIE['kp_cookie_consent'] ?? '' ) ) {
            return;
        }

        if( ! headers_sent( ) ) {
            header_register_callback( array( $this, 'clear_cookies' ) );
        }

    }

    /**
     * clear_cookies
     *
     * Strip Set-Cookie headers and expire cookies sent with this request.
     *
     * @since 8.4
     * @access public
    */
    public function clear_cookies( ) : void {

        // drop anything set during this request
        header_remove( 'Set-Cookie' );

        // read the raw names so array-style cookies stay intact
        $names = array( );
        foreach( explode( ';', wp_unslash( $_SERVER['HTTP_COOKIE'] ?? '' ) ) as $pair ) {
            $name = trim( explode( '=', $pair, 2 )[0] );
            if( '' !== $name && 'kp_cookie_consent' !== $name && false === strpbrk( $name, "=,; \t\r\n\v\f" ) && ! str_contains( $name, "\0" ) ) {
                $names[] = $name;
            }
        }

        if( ! $names ) {
            return;
        }

        // expire the cookies on the paths and domains WordPress can use
        $parts = explode( '.', (string) wp_parse_url( home_url( ), PHP_URL_HOST ) );
        $paths = array_unique( array( '/', COOKIEPATH, SITECOOKIEPATH ) );
        $domains = array( '', (string) COOKIE_DOMAIN );
        for( $i = 0; $i < count( $parts ) - 1; $i++ ) {
            $domains[] = implode( '.', array_slice( $parts, $i ) );
        }

        $domains = array_unique( $domains );
        foreach( array_unique( $names ) as $name ) {
            foreach( $paths as $path ) {
                foreach( $domains as $domain ) {
                    setcookie( $name, '', array(
                        'expires'  => 1,
                        'path'     => $path,
                        'domain'   => $domain,
                        'secure'   => is_ssl( ),
                        'samesite' => 'Lax',
                    ) );
                }
            }
        }

        // the auth cookies also live on admin and plugin paths
        if( in_array( LOGGED_IN_COOKIE, $names, true ) ) {
            wp_clear_auth_cookie( );
        }

    }

}
