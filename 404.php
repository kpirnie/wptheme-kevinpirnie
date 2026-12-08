<?php
/**
 * 404.php
 *
 * This gives visitors a way to find content when a page is missing.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// render the original 404 callout before the header so its block styles load
$contact_cta = do_blocks( '<!-- wp:kpt/cta-block {"ctaId":944} /-->' );
$contact_page = $contact_cta ? null : get_page_by_path( 'about-kevin-pirnie/lets-talk' );

get_header( );
?>

<section class="section kpt-not-found">
    <h1><?php esc_html_e( '404 – Page Not Found', 'kpt' ); ?></h1>
    <p><?php esc_html_e( 'This page may have moved. Use the site menu or search to find what you’re looking for.', 'kpt' ); ?></p>
    <?php get_search_form( array( 'aria_label' => __( 'Find a page', 'kpt' ) ) ); ?>
</section>

<?php if( $contact_cta ) :
    echo $contact_cta; // The CTA block renders and escapes the callout.
elseif( $contact_page && 'publish' === $contact_page -> post_status ) : ?>
    <div class="section kpt-not-found">
        <a class="home-hero-button" href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>"><?php esc_html_e( 'Get in Touch', 'kpt' ); ?></a>
    </div>
<?php endif;

get_footer( );
