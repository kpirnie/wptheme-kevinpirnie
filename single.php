<?php
/**
 * single.php
 *
 * This renders a single article and its featured image.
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

    // use the article's featured image for its hero
    get_template_part( 'partials/content/hero', null, array(
        'title'   => get_the_title( ),
        'post_id' => get_the_ID( ),
    ) );

    $article = 'post' === get_post_type( );
    ?>
    <section class="section">
        <div<?php echo $article ? ' class="article-layout"' : ''; ?>>
            <article id="post-<?php the_ID( ); ?>" <?php post_class( 'article-content' ); ?>>
                <?php if( $article ) : ?>
                    <p class="article-byline">
                        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><svg class="kpt-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg> <?php echo esc_html( get_the_date( ) ); ?></time>
                        <span><svg class="kpt-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg> <?php the_author( ); ?></span>
                    </p>
                    <?php if( has_excerpt( ) && ! post_password_required( ) ) :
                        the_excerpt( );
                    endif;
                endif;

                the_content( );
                wp_link_pages( );

                // keep the article taxonomy links with the article
                if( $article && ! post_password_required( ) ) {
                    get_template_part( 'partials/content/article-taxonomies' );
                    the_post_navigation( array(
                        'prev_text' => '<span class="kpt-post-page-label">' . esc_html__( 'Previous Article', 'kpt' ) . '</span>%title',
                        'next_text' => '<span class="kpt-post-page-label">' . esc_html__( 'Next Article', 'kpt' ) . '</span>%title',
                    ) );
                }
                ?>
            </article>
            <?php if( $article ) :
                get_template_part( 'partials/sidebar/articles' );
            endif; ?>
        </div>
    </section>
<?php endwhile;

get_footer( );
