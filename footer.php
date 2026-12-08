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
    <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'container_aria_label' => __( 'Footer navigation', 'kpt' ), 'fallback_cb' => false ) ); ?>
    <?php the_privacy_policy_link( ); ?>
</footer>
<?php wp_footer( ); ?>
</body>
</html>
