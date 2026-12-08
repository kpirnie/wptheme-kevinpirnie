<?php
/**
 * partials/content/cookie.php
 *
 * This displays the cookie notice and the published policy.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// use the existing policy page when it is available to the visitor
$policy = get_page_by_path( 'about-kevin-pirnie/cookie-policy' );
if( ! $policy ) {
    $policy = get_page_by_path( 'cookie-policy' );
}

$policy_url = '';
$policy_content = '';
if( $policy && 'publish' === $policy -> post_status && '' === $policy -> post_password ) {
    $policy_url = get_permalink( $policy );
    $policy_content = wp_kses_post( wpautop( $policy -> post_content ) );
}
?>

<dialog id="kp-cookie-notice" class="kpt-cookie-dialog" aria-labelledby="kp-cookie-title">
    <h2 id="kp-cookie-title"><?php esc_html_e( 'Cookie Consent', 'kpt' ); ?></h2>
    <p><?php esc_html_e( 'This website uses cookies to remember preferences, measure site traffic, and personalize content.', 'kpt' ); ?></p>
    <p><?php esc_html_e( 'Select Accept to allow these cookies or Decline to turn off tracking cookies.', 'kpt' ); ?></p>
    <?php if( $policy_url ) : ?>
        <p><a id="kp-cookie-learn-more" href="<?php echo esc_url( $policy_url ); ?>"><?php esc_html_e( 'Learn more about our Cookie Policy', 'kpt' ); ?></a></p>
    <?php endif; ?>
    <div class="kpt-cookie-actions">
        <button type="button" id="kp-cookie-decline"><?php esc_html_e( 'Decline', 'kpt' ); ?></button>
        <button type="button" id="kp-cookie-accept"><?php esc_html_e( 'Accept', 'kpt' ); ?></button>
    </div>
</dialog>

<?php if( $policy_content ) : ?>
    <dialog id="kp-cookie-modal" class="kpt-cookie-dialog kpt-cookie-policy" aria-labelledby="kp-cookie-policy-title">
        <header>
            <h2 id="kp-cookie-policy-title"><?php esc_html_e( 'Cookie Policy', 'kpt' ); ?></h2>
            <form method="dialog">
                <button type="submit" autofocus><?php esc_html_e( 'Close', 'kpt' ); ?></button>
            </form>
        </header>
        <div class="article-content"><?php echo $policy_content; // Sanitized with wp_kses_post above. ?></div>
        <a href="<?php echo esc_url( $policy_url ); ?>"><?php esc_html_e( 'Open Cookie Policy page', 'kpt' ); ?></a>
    </dialog>
<?php endif; ?>
