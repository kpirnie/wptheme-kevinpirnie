<?php
/**
 * footer.php
 *
 * This is the main footer template.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// only render the widget columns that have content assigned
$footer_columns = array_filter( array( 'footer-1', 'footer-2', 'footer-3' ), 'is_active_sidebar' );
$site_icon = get_site_icon_url( 48 );
?>
</main>
<footer class="site-footer shell">
    <?php if( $footer_columns ) : ?>
        <div class="site-footer-widgets">
            <?php foreach( $footer_columns as $column ) : ?>
                <div class="site-footer-column"><?php dynamic_sidebar( $column ); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="site-footer-meta">
        <div class="site-footer-brand">
            <?php if( $site_icon ) : ?>
                <img src="<?php echo esc_url( $site_icon ); ?>" alt="" width="48" height="48" loading="lazy">
            <?php endif; ?>
            <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
        </div>
        <div class="footer-navigation">
            <?php
            // pull in the assigned social and footer links
            wp_nav_menu( array(
                'theme_location'       => 'social',
                'container'            => 'nav',
                'container_aria_label' => __( 'Social links', 'kpt' ),
                'fallback_cb'          => false,
            ) );
            wp_nav_menu( array(
                'theme_location'       => has_nav_menu( 'bottom' ) ? 'bottom' : 'footer',
                'container'            => 'nav',
                'container_aria_label' => __( 'Footer navigation', 'kpt' ),
                'fallback_cb'          => false,
            ) );
            the_privacy_policy_link( );
            ?>
        </div>
    </div>
</footer>
<button class="kpt-scroll-top" id="scroll-to-top" type="button" aria-label="<?php esc_attr_e( 'Scroll to top', 'kpt' ); ?>" hidden>
    <span aria-hidden="true">↑</span>
</button>
<?php get_template_part( 'partials/content/cookie' ); ?>
<?php wp_footer( ); ?>
</body>
</html>
