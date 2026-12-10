<?php
/**
 * header.php
 *
 * This is the main header template.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

?>
<!doctype html>
<html <?php language_attributes( ); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head( ); ?>
</head>
<body <?php body_class( ); ?>>
<?php wp_body_open( ); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'kpt' ); ?></a>
<header id="site-top" class="site-header-stack" tabindex="-1">
    <div class="site-utility">
        <?php wp_nav_menu( array(
            'theme_location'       => 'top',
            'container'            => 'nav',
            'container_class'      => 'utility-contact',
            'container_aria_label' => __( 'Contact information', 'kpt' ),
            'fallback_cb'          => false,
            'depth'                => 1,
        ) ); ?>
        <?php wp_nav_menu( array(
            'theme_location'       => 'social',
            'container'            => 'nav',
            'container_class'      => 'utility-social',
            'container_aria_label' => __( 'Social links', 'kpt' ),
            'fallback_cb'          => false,
            'depth'                => 1,
        ) ); ?>
    </div>
    <div class="site-header">
    <?php if( has_custom_logo( ) ) : ?>
        <?php the_custom_logo( ); ?>
    <?php else : ?>
        <a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
    <?php endif; ?>
    <button type="button" class="menu-toggle" aria-controls="primary-navigation" aria-expanded="false" hidden>
        <?php esc_html_e( 'Menu', 'kpt' ); ?>
    </button>
    <div id="primary-navigation" class="site-navigation" data-submenu-label="<?php esc_attr_e( 'Toggle submenu', 'kpt' ); ?>">
        <nav aria-label="<?php esc_attr_e( 'Primary navigation', 'kpt' ); ?>">
            <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) ); ?>
        </nav>
        <details class="site-search">
            <summary>
                <span class="screen-reader-text"><?php esc_html_e( 'Search', 'kpt' ); ?></span>
                <?php echo KPT_Icons::render( 'search' ); // The icon renderer escapes the sprite URL. ?>
            </summary>
            <?php get_search_form( ); ?>
        </details>
        <div class="site-search-mobile">
            <?php get_search_form( ); ?>
        </div>
    </div>
    </div>
</header>
<main id="content" class="shell">
