<?php
/**
 * Social Icon Menu Block
 *
 * This renders the menu assigned to the Social location.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

$menu = wp_nav_menu( array(
    'theme_location' => 'social',
    'container'      => false,
    'menu_class'     => 'kpt-social-menu',
    'fallback_cb'    => false,
    'depth'          => 1,
    'echo'           => false,
) );

if( $menu ) : ?>
    <nav <?php echo get_block_wrapper_attributes( array( 'aria-label' => __( 'Social links', 'kpt' ) ) ); ?>>
        <?php echo $menu; // WordPress renders the assigned menu and its accessible icons. ?>
    </nav>
<?php endif;
