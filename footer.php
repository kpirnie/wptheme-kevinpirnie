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
// find the same published cookie policy used by the consent notice
$cookie_policy = get_page_by_path( 'about-kevin-pirnie/cookie-policy' ) ?: get_page_by_path( 'cookie-policy' );
$cookie_url = $cookie_policy && 'publish' === $cookie_policy -> post_status && '' === $cookie_policy -> post_password ? get_permalink( $cookie_policy ) : '';
?>
    <div class="site-bottom-wave" aria-hidden="true"></div>
</main>
<footer class="site-footer">
    <?php if( $footer_columns ) : ?>
        <div class="site-footer-widgets shell">
            <?php foreach( $footer_columns as $column ) : ?>
                <div class="site-footer-column"><?php
                    // hide the redundant privacy widget without deleting its settings
                    $hide_privacy_widget = static function ( $instance, $widget ) {
                        return is_array( $instance ) && 'Data Protection & Privacy' === html_entity_decode( wp_strip_all_tags( (string) ( $instance['title'] ?? '' ) ), ENT_QUOTES, 'UTF-8' ) ? false : $instance;
                    };
                    add_filter( 'widget_display_callback', $hide_privacy_widget, 10, 2 );
                    dynamic_sidebar( $column );
                    remove_filter( 'widget_display_callback', $hide_privacy_widget, 10 );
                    ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="site-footer-secondary">
        <div class="site-footer-meta shell">
            <p>Copyright &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>, <?php esc_html_e( 'All Rights Reserved.', 'kpt' ); ?></p>
            <nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Privacy and cookie policies', 'kpt' ); ?>">
                <?php $privacy_page = get_page_by_path( 'data-protection-privacy-policy' ); ?>
                <?php if( $privacy_page && $cookie_url ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $privacy_page ) ); ?>" rel="privacy-policy"><?php esc_html_e( 'Privacy Policy', 'kpt' ); ?></a>
                    <a href="<?php echo esc_url( $cookie_url ); ?>"><?php esc_html_e( 'Cookie Policy', 'kpt' ); ?></a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</footer>
<button class="kpt-scroll-top" id="scroll-to-top" type="button" aria-label="<?php esc_attr_e( 'Scroll to top', 'kpt' ); ?>" hidden>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
        <path d="m6 15 6-6 6 6" />
    </svg>
</button>
<?php get_template_part( 'partials/content/cookie' ); ?>
<?php wp_footer( ); ?>
</body>
</html>
