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

    $project_id = get_the_ID( );
    $image_id = post_password_required( ) ? 0 : get_post_thumbnail_id( $project_id );
    $screenshot_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
    $backdrop = $screenshot_url ? wp_get_attachment_image( $image_id, 'large', false, array(
        'alt'           => '',
        'class'         => 'portfolio-project-backdrop',
        'loading'       => 'eager',
        'fetchpriority' => 'high',
        'sizes'         => '100vw',
    ) ) : '';

    if( $backdrop ) {
        get_template_part( 'partials/content/portfolio-hero', null, array(
            'title'          => get_the_title( ),
            'backdrop'       => $backdrop,
            'screenshot_url' => $screenshot_url,
        ) );
    } else {
        get_template_part( 'partials/content/hero', null, array(
            'title'   => get_the_title( ),
            'post_id' => $project_id,
        ) );
    }

    // skip the current project's Featured Image block when the hero already shows it
    $hide_duplicate_image = static function ( string $html, array $parsed_block, WP_Block $block ) use ( $project_id ) : string {
        return (int) ( $block -> context['postId'] ?? 0 ) === $project_id ? '' : $html;
    };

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
        <div class="portfolio-detail">
            <article id="post-<?php echo esc_attr( $project_id ); ?>" <?php post_class( 'article-content' ); ?>>
                <?php
                if( has_excerpt( ) && ! post_password_required( ) ) {
                    the_excerpt( );
                }

                if( $backdrop ) {
                    add_filter( 'render_block_core/post-featured-image', $hide_duplicate_image, 10, 3 );
                }
                the_content( );
                if( $backdrop ) {
                    remove_filter( 'render_block_core/post-featured-image', $hide_duplicate_image, 10 );
                }
                wp_link_pages( );

                if( ! post_password_required( ) ) {
                    the_post_navigation( array(
                        'prev_text' => '<span aria-hidden="true">←</span> %title',
                        'next_text' => '%title <span aria-hidden="true">→</span>',
                    ) );
                }
                ?>
                <h2>Featured Projects</h2>
                <?php echo do_blocks( '<!-- wp:kpt/portfolio-block /-->' ); ?>
            </article>
            <aside class="card portfolio-sidebar">
                <?php if( $projects ) : ?>
                    <div data-sidebar-disclosure>
                        <h2><?php esc_html_e( 'Recent Projects', 'kpt' ); ?></h2>
                        <ul id="<?php echo esc_attr( wp_unique_id( 'recent-projects-' ) ); ?>" class="article-index-list">
                            <?php foreach( $projects as $project ) : ?>
                                <li><a href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ?: __( 'Untitled project', 'kpt' ) ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
<?php endwhile;

get_footer( );
