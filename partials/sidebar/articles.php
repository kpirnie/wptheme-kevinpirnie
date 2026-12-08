<?php
/**
 * partials/sidebar/articles.php
 *
 * This renders the article search and archive links.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// pull the existing article archive, category, and tag lists
$archives = wp_get_archives( array(
    'type'            => 'monthly',
    'limit'           => 12,
    'show_post_count' => true,
    'echo'            => false,
) );
$categories = get_categories( array( 'orderby' => 'name', 'order' => 'ASC' ) );
$tags = get_tags( array( 'orderby' => 'count', 'order' => 'DESC' ) );
?>

<aside class="article-sidebar" aria-label="<?php esc_attr_e( 'Browse articles', 'kpt' ); ?>">
    <section class="card">
        <h2><?php esc_html_e( 'Search', 'kpt' ); ?></h2>
        <?php get_search_form( array( 'aria_label' => __( 'Search from the article sidebar', 'kpt' ) ) ); ?>
    </section>
    <?php if( $archives ) : ?>
        <section class="card">
            <h2><?php esc_html_e( 'Article Archives', 'kpt' ); ?></h2>
            <ul><?php echo wp_kses_post( $archives ); ?></ul>
        </section>
    <?php endif; ?>
    <?php if( $categories ) : ?>
        <section class="card">
            <h2><?php esc_html_e( 'Article Categories', 'kpt' ); ?></h2>
            <ul class="article-taxonomy-links article-category-list">
                <?php foreach( $categories as $category ) : ?>
                    <li>
                        <a href="<?php echo esc_url( get_category_link( $category ) ); ?>"<?php echo is_category( $category -> term_id ) ? ' aria-current="page"' : ''; ?>>
                            <?php echo esc_html( $category -> name ); ?>
                            <span><?php echo esc_html( number_format_i18n( $category -> count ) ); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
    <?php if( $tags && ! is_wp_error( $tags ) ) : ?>
        <section class="card">
            <h2><?php esc_html_e( 'Article Tags', 'kpt' ); ?></h2>
            <ul class="article-taxonomy-links">
                <?php foreach( $tags as $tag ) : ?>
                    <li><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag -> name ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
