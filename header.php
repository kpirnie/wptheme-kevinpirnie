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
<header class="site-header shell">
    <?php if( has_custom_logo( ) ) : ?>
        <?php the_custom_logo( ); ?>
    <?php else : ?>
        <a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
    <?php endif; ?>
    <nav aria-label="<?php esc_attr_e( 'Primary navigation', 'kpt' ); ?>">
        <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) ); ?>
    </nav>
</header>
<main id="content" class="shell">
