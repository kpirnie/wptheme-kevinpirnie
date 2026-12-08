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

?>
</main>
<footer class="site-footer shell">
    <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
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
        ?>
    </div>
    <?php the_privacy_policy_link( ); ?>
</footer>
<?php get_template_part( 'partials/content/cookie' ); ?>
<?php wp_footer( ); ?>
</body>
</html>
