<?php
/**
 * page.php
 *
 * This renders a page and its featured image.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

get_header( );

while( have_posts( ) ) :
    the_post( );

    // give the homepage its own introduction
    $home = is_front_page( ) && ! post_password_required( );
    if( $home ) {
        get_template_part( 'partials/content/home-hero' );
    } else {
        get_template_part( 'partials/content/hero', null, array(
            'title'   => get_the_title( ),
            'post_id' => get_the_ID( ),
        ) );
    }
    ?>
    <article id="page-<?php the_ID( ); ?>" <?php post_class( $home ? 'home-content article-content' : 'section article-content' ); ?>>
        <?php
        if( ! $home && wp_get_post_parent_id( get_the_ID( ) ) ) {
            get_template_part( 'partials/navigation/breadcrumbs' );
        }

        the_content( );
        wp_link_pages( );
        ?>
    </article>
<?php endwhile;

get_footer( );
