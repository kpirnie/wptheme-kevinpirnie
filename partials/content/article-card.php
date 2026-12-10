<?php
/**
 * partials/content/article-card.php
 *
 * This renders an article card in a listing or the latest articles block.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

$article = $args['article'] ?? get_post( );
if( ! $article instanceof WP_Post ) {
    return;
}

$title = get_the_title( $article ) ?: __( 'Untitled', 'kpt' );
$url = get_permalink( $article );
$heading = ! empty( $args['under_heading'] ) ? 'h3' : 'h2';

// show the first category for article cards that have one
$categories = 'post' === $article -> post_type ? get_the_category( $article -> ID ) : array( );
$category = $categories[0] ?? null;
?>

<article <?php post_class( 'card kpt-article-card', $article ); ?>>
    <?php if( ! empty( $args['show_image'] ) ) : ?>
        <div class="kpt-article-card-image">
            <?php
            if( ! post_password_required( $article ) ) {
                echo get_the_post_thumbnail( $article, 'articlelist', array( 'alt' => '', 'loading' => 'lazy' ) );
            }
            ?>
        </div>
    <?php endif; ?>
    <<?php echo $heading; ?>><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></<?php echo $heading; ?>>
    <?php echo wp_kses_post( apply_filters( 'the_excerpt', get_the_excerpt( $article ) ) ); ?>
    <div class="kpt-article-card-meta">
        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $article ) ); ?>"><svg class="kpt-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg> <?php echo esc_html( get_the_date( '', $article ) ); ?></time>
        <?php if( $category instanceof WP_Term ) : ?>
            <span aria-hidden="true">·</span>
            <a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category -> name ); ?></a>
        <?php endif; ?>
    </div>
    <a class="kpt-article-more" href="<?php echo esc_url( $url ); ?>">
        <?php esc_html_e( 'Read More', 'kpt' ); ?>
        <span class="screen-reader-text"><?php echo esc_html( ' ' . $title ); ?></span>
        <span aria-hidden="true">→</span>
    </a>
</article>
