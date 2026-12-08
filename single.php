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
        <?php get_template_part( 'partials/navigation/breadcrumbs' ); ?>
        <div<?php echo $article ? ' class="article-layout"' : ''; ?>>
            <article id="post-<?php the_ID( ); ?>" <?php post_class( 'article-content' ); ?>>
                <?php if( $article ) : ?>
                    <p class="article-byline">
                        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( ) ); ?></time>
                        <span><?php the_author( ); ?></span>
                    </p>
                    <?php if( has_excerpt( ) && ! post_password_required( ) ) :
                        the_excerpt( );
                    endif;
                endif;

                the_content( );
                wp_link_pages( );

                // keep the article taxonomy links with the article
                if( $article && ! post_password_required( ) ) {
                    the_category( ', ' );
                    the_tags( '<p>', ', ', '</p>' );
                    the_post_navigation( );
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
