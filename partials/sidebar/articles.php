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

// place the archive count inside the link so it can use the category row layout
$format_archive_count = static function ( $html, $url, $text, $format, $before, $after ) {
    if( 'html' !== $format || ! preg_match( '/^&nbsp;\(([0-9]+)\)$/', $after, $count ) ) {
        return $html;
    }

    $count_markup = '<span>' . esc_html( number_format_i18n( (int) $count[1] ) ) . '</span>';
    return str_replace( '</a>' . $after, $count_markup . '</a>', $html );
};
add_filter( 'get_archives_link', $format_archive_count, 10, 6 );
$archives = wp_get_archives( array(
    'type'            => 'monthly',
    'limit'           => 12,
    'show_post_count' => true,
    'echo'            => false,
) );
remove_filter( 'get_archives_link', $format_archive_count, 10 );

// pull the existing article category and tag lists
$categories = get_categories( array( 'orderby' => 'name', 'order' => 'ASC' ) );
$tags = get_tags( array( 'orderby' => 'count', 'order' => 'DESC' ) );
?>

<aside class="article-sidebar" aria-label="<?php esc_attr_e( 'Browse articles', 'kpt' ); ?>">
    <section class="card">
        <h2><?php esc_html_e( 'Search', 'kpt' ); ?></h2>
        <?php get_search_form( array( 'aria_label' => __( 'Search from the article sidebar', 'kpt' ) ) ); ?>
    </section>
    <?php if( $archives ) : ?>
        <section class="card" data-sidebar-disclosure>
            <h2><?php esc_html_e( 'Article Archives', 'kpt' ); ?></h2>
            <ul id="<?php echo esc_attr( wp_unique_id( 'article-archives-' ) ); ?>" class="article-taxonomy-links article-index-list"><?php echo wp_kses_post( $archives ); ?></ul>
        </section>
    <?php endif; ?>
    <?php if( $categories ) : ?>
        <section class="card" data-sidebar-disclosure>
            <h2><?php esc_html_e( 'Article Categories', 'kpt' ); ?></h2>
            <ul id="<?php echo esc_attr( wp_unique_id( 'article-categories-' ) ); ?>" class="article-taxonomy-links article-index-list">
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
        <section class="card article-sidebar-tags">
            <h2><?php esc_html_e( 'Article Tags', 'kpt' ); ?></h2>
            <ul class="article-taxonomy-links">
                <?php foreach( $tags as $tag ) : ?>
                    <li><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag -> name ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
