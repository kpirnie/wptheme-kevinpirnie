<?php
/**
 * partials/content/listing.php
 *
 * This renders the current list of results.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

?>
<section class="section">
    <h1><?php echo esc_html( is_archive( ) ? get_the_archive_title( ) : __( 'Articles', 'kpt' ) ); ?></h1>
    <?php if( have_posts( ) ) : ?>
        <div class="cards">
            <?php while( have_posts( ) ) : the_post( ); ?>
                <article <?php post_class( 'card' ); ?>>
                    <h2><a href="<?php the_permalink( ); ?>"><?php the_title( ); ?></a></h2>
                    <?php the_excerpt( ); ?>
                    <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( ) ); ?></time>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination( ); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No articles found.', 'kpt' ); ?></p>
    <?php endif; ?>
</section>
