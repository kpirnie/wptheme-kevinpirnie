<?php
/**
 * single-kpt_portfolio.php
 *
 * This renders a portfolio project and its sidebar.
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

    // use the project image as the hero
    get_template_part( 'partials/content/hero', null, array(
        'title'   => get_the_title( ),
        'post_id' => get_the_ID( ),
    ) );

    $project_id = get_the_ID( );

    // keep the project list alongside the content
    $projects = get_posts( array(
        'post_type'      => 'kpt_portfolio',
        'post_status'    => 'publish',
        'has_password'   => false,
        'posts_per_page' => -1,
        'post__not_in'   => array( $project_id ),
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );
    ?>
    <section class="section">
        <?php if( function_exists( 'yoast_breadcrumb' ) ) :
            yoast_breadcrumb( '<nav class="portfolio-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'kpt' ) . '">', '</nav>' );
        endif; ?>
        <div class="portfolio-detail">
            <article id="post-<?php echo esc_attr( $project_id ); ?>" <?php post_class( 'article-content' ); ?>>
                <?php
                if( has_excerpt( ) && ! post_password_required( ) ) {
                    the_excerpt( );
                }

                the_content( );
                wp_link_pages( );

                if( ! post_password_required( ) ) {
                    the_post_navigation( );
                }
                ?>
            </article>
            <aside class="card portfolio-sidebar">
                <?php get_search_form( ); ?>
                <?php if( $projects ) : ?>
                    <h2><?php esc_html_e( 'Recent Projects', 'kpt' ); ?></h2>
                    <ul>
                        <?php foreach( $projects as $project ) : ?>
                            <li><a href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ?: __( 'Untitled project', 'kpt' ) ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </aside>
        </div>
    </section>
<?php endwhile;

get_footer( );
