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
    <?php if( is_404( ) ) : ?>
        <h1><?php esc_html_e( 'Page not found', 'kpt' ); ?></h1>
        <?php get_search_form( ); ?>
    <?php endif; ?>
    <?php if( have_posts( ) ) : ?>
        <div class="cards">
            <?php while( have_posts( ) ) : the_post( ); ?>
                <?php get_template_part( 'partials/content/article-card' ); ?>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination( ); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No articles found.', 'kpt' ); ?></p>
    <?php endif; ?>
</section>
