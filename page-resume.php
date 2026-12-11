<?php
/**
 * page-resume.php
 *
 * This is the resume page and its print preview.
 *
 * Template Name: Kevin's Resume
 * Template Post Type: page
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// pull in the shared resume and print styles
$version = wp_get_theme( ) -> get( 'Version' );
$assets = get_template_directory_uri( ) . '/assets/';
wp_enqueue_style( 'kpt-resume', $assets . 'css/resume.css', array( ), (string) filemtime( KPT_PATH . 'assets/css/resume.css' ) );

// serve the same content in a print-friendly document
if( '1' === ( $_GET['kpt_resume_print'] ?? '' ) && have_posts( ) && ! post_password_required( get_queried_object_id( ) ) ) {
    the_post( );
    get_template_part( 'partials/resume/print' );
    return;
}

wp_enqueue_script( 'kpt-resume', $assets . 'js/resume.js', array( ), $version, true );

get_header( );

while( have_posts( ) ) :
    the_post( );

    get_template_part( 'partials/content/hero', null, array(
        'title'   => get_the_title( ),
        'post_id' => get_the_ID( ),
    ) );

    $protected = post_password_required( );
    ?>
    <article id="page-<?php the_ID( ); ?>" <?php post_class( 'section kpt-resume-page' ); ?>>
        <?php if( ! $protected ) :
            // keep the print link usable when the dialog is unavailable
            $resume_url = is_preview( ) ? get_preview_post_link( ) : get_permalink( );
            $print_url  = add_query_arg( 'kpt_resume_print', '1', $resume_url );
            $pdf_id     = (int) get_post_meta( get_the_ID( ), 'resume_pdf', true );
            $pdf_url    = $pdf_id && 'application/pdf' === get_post_mime_type( $pdf_id ) ? wp_get_attachment_url( $pdf_id ) : '';

            // keep the existing download available until a replacement is selected
            if( ! $pdf_id ) {
                $uploads = wp_get_upload_dir( );
                $prior_pdf = '/2026/08/KevinPirnie-Resume-08032026.pdf';
                if( is_file( $uploads['basedir'] . $prior_pdf ) ) {
                    $pdf_url = $uploads['baseurl'] . $prior_pdf;
                }
            }
            ?>
            <div class="kpt-resume-actions">
                <a class="home-hero-button home-hero-primary" data-resume-preview href="<?php echo esc_url( $print_url ); ?>"><?php esc_html_e( 'Print My Resume', 'kpt' ); ?></a>
                <?php if( $pdf_url ) : ?>
                    <a class="home-hero-button" href="<?php echo esc_url( $pdf_url ); ?>" download><?php esc_html_e( 'Download PDF', 'kpt' ); ?></a>
                <?php endif; ?>
            </div>
            <dialog class="kpt-resume-dialog" aria-labelledby="kpt-resume-dialog-title">
                <div class="kpt-resume-dialog-bar">
                    <h2 id="kpt-resume-dialog-title"><?php esc_html_e( 'Print Preview', 'kpt' ); ?></h2>
                    <form method="dialog">
                        <button type="submit" autofocus><?php esc_html_e( 'Close', 'kpt' ); ?></button>
                    </form>
                </div>
                <iframe title="<?php esc_attr_e( 'Printable resume', 'kpt' ); ?>"></iframe>
                <div class="kpt-resume-dialog-bar">
                    <button type="button" data-resume-print disabled><?php esc_html_e( 'Print', 'kpt' ); ?></button>
                    <a href="<?php echo esc_url( $print_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open printable resume', 'kpt' ); ?></a>
                </div>
            </dialog>
        <?php endif; ?>
        <?php get_template_part( 'partials/resume/content' ); ?>
    </article>
<?php endwhile;

get_footer( );
