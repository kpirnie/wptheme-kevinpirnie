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
     * sprite_url
     *
     * Get the shared sprite URL with its asset version.
     *
     * @since 8.4
     * @access public
     * @return string The versioned sprite URL.
    */
    public static function sprite_url( ) : string {

        $path = 'assets/images/icons.svg';
        return add_query_arg( 'ver', (string) filemtime( KPT_PATH . $path ), get_template_directory_uri( ) . '/' . $path );

    }

    /**
     * render
     *
     * Render the selected icon from our sprite.
     *
     * @since 8.4
     * @access public
     * @param string $icon The selected sprite icon ID.
     * @return string Icon markup, if available.
    */
    public static function render( string $icon ) : string {

        // use the sprite only when the selected symbol exists
        if( 'search' !== $icon && ! isset( self::choices( )[$icon] ) ) {
            return '';
        }

        return self::render_symbol( $icon );

    }

    /**
     * render_symbol
     *
     * Render a known symbol from the shared sprite.
     *
     * @since 8.4
     * @access private
     * @param string $icon The sprite symbol ID.
     * @return string The decorative SVG markup.
    */
    private static function render_symbol( string $icon ) : string {

        return sprintf(
            '<svg class="kpt-sprite-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><use href="%s"></use></svg>',
            esc_url( self::sprite_url( ) . '#' . $icon )
        );

    }

    /**
     * primary_submenu_title
     *
     * Add a decorative icon to child items in the primary menu.
     *
     * @since 8.4
     * @access public
     * @param string $title The menu item's title.
     * @param WP_Post $item The menu item.
     * @param stdClass $args The menu arguments.
     * @param int $depth The menu item's depth.
     * @return string The title with its icon.
    */
    public static function primary_submenu_title( string $title, WP_Post $item, stdClass $args, int $depth ) : string {

        if( 0 === $depth || 'primary' !== ( $args -> theme_location ?? '' ) ) {
            return $title;
        }

        // read the icon explicitly assigned in the menu item's CSS Classes field
        $icons = array(
            'icon-user'      => 'user',
            'icon-tools'     => 'tools',
            'icon-terminal'  => 'terminal',
            'icon-server'    => 'server',
            'icon-shield'    => 'shield',
            'icon-code'      => 'code',
            'icon-briefcase' => 'briefcase',
            'icon-articles'  => 'articles',
            'icon-resume'    => 'resume',
            'icon-lock'      => 'lock',
            'icon-cookie'    => 'cookie',
        );
        $matches = array_intersect_key( $icons, array_flip( (array) $item -> classes ) );

        return $matches ? self::render_symbol( reset( $matches ) ) . '<span>' . $title . '</span>' : $title;

    }

    /**
     * footer_social_menu_args
     *
     * Apply the social icon layout to the mini social menu in footer widgets.
     *
     * @since 8.4
     * @access public
     * @param array $menu_args The menu display arguments.
     * @param WP_Term $menu The assigned menu.
     * @param array $widget_args The sidebar display arguments.
     * @return array The menu display arguments.
    */
    public static function footer_social_menu_args( array $menu_args, WP_Term $menu, array $widget_args ) : array {

        if( 'mini-social' === $menu -> slug && str_starts_with( $widget_args['id'] ?? '', 'footer-' ) ) {
            $menu_args['menu_class'] = ( $menu_args['menu_class'] ?? 'menu' ) . ' kpt-social-menu mini-social';
        }

        return $menu_args;

    }

    /**
     * social_menu_title
     *
     * Add the sprite icon to the assigned social menu links.
     *
     * @since 8.4
     * @access public
     * @param string $title The menu item's title.
     * @param WP_Post $item The menu item.
     * @param stdClass $args The menu arguments.
     * @return string The title with its social icon.
    */
    public static function social_menu_title( string $title, WP_Post $item, stdClass $args ) : string {

        if( 'social' !== ( $args -> theme_location ?? '' ) && ! in_array( 'mini-social', explode( ' ', $args -> menu_class ?? '' ), true ) ) {
            return $title;
        }

        $classes = (array) $item -> classes;
        $url = (array) wp_parse_url( $item -> url );
        $host = preg_replace( '/^(?:www|m)\./', '', strtolower( $url['host'] ?? '' ) );

        // match the original icon classes before inferring an icon from the URL
        $icons = array(
            'github'        => array( 'github.com', 'icon-github' ),
            'gist'          => array( 'gist.github.com', 'icon-github-alt' ),
            'linkedin'      => array( 'linkedin.com', 'icon-linkedin', 'icon-linkedin-in' ),
            'facebook'      => array( 'facebook.com', 'icon-facebook', 'icon-facebook-f' ),
            'instagram'     => array( 'instagram.com', 'icon-instagram' ),
            'x'             => array( 'x.com', 'twitter.com', 'icon-twitter', 'icon-x-twitter' ),
            'mastodon'      => array( 'mastodon.social', 'icon-mastodon' ),
            'bluesky'       => array( 'bsky.app', 'icon-bluesky' ),
            'youtube'       => array( 'youtube.com', 'youtu.be', 'icon-youtube' ),
            'threads'       => array( 'threads.net', 'threads.com', 'icon-threads' ),
            'discord'       => array( 'discord.com', 'discord.gg', 'icon-discord' ),
            'reddit'        => array( 'reddit.com', 'icon-reddit', 'icon-reddit-alien' ),
            'google'        => array( 'g.dev', 'developers.google.com', 'icon-google' ),
            'wordpress'     => array( 'wordpress.org', 'profiles.wordpress.org', 'icon-wordpress', 'icon-wordpress-simple' ),
            'flipboard'     => array( 'flipboard.com', 'icon-flipboard' ),
            'stackoverflow' => array( 'stackoverflow.com', 'icon-stack-overflow' ),
            'packagist'     => array( 'packagist.org', 'icon-php' ),
            'docker'        => array( 'hub.docker.com', 'icon-docker' ),
            'xda'           => array( 'xdaforums.com', 'xda-developers.com', 'icon-android' ),
            'rss'           => array( 'icon-rss', 'icon-square-rss' ),
        );

        $name = 'link';
        foreach( $icons as $key => $matches ) {
            if( array_intersect( $classes, $matches ) ) {
                $name = $key;
                break;
            }
        }

        if( 'link' === $name ) {
            foreach( $icons as $key => $matches ) {
                if( in_array( $host, $matches, true ) ) {
                    $name = $key;
                    break;
                }
            }

            if( 'link' === $name && preg_match( '~/(?:feed|rss)/?$~i', $url['path'] ?? '' ) ) {
                $name = 'rss';
            }
        }

        $icon = sprintf(
            '<svg class="kpt-social-icon" viewBox="0 0 640 640" aria-hidden="true" focusable="false"><use width="640" height="640" href="%s"></use></svg>',
            esc_url( self::sprite_url( ) . '#social-' . $name )
        );
        $label = esc_html( trim( wp_strip_all_tags( $title ) ) ?: ( $host ?: __( 'Social link', 'kpt' ) ) );

        // icon-only items still need the menu label for screen readers
        if( in_array( 'symbol-only', $classes, true ) ) {
            return $icon . '<span class="screen-reader-text">' . $label . '</span>';
        }

        $contents = in_array( 'symbol-right', $classes, true ) ? $label . $icon : $icon . $label;
        return '<span class="kpt-social-link">' . $contents . '</span>';

    }

}
