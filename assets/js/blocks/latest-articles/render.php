<?php
/**
 * Latest Articles Block
 *
 * This displays the latest posts from the notebook.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// pull the latest public articles without disturbing the page loop
$articles = get_posts( array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'has_password'   => false,
    'posts_per_page' => 3,
    'orderby'        => array( 'date' => 'DESC', 'ID' => 'DESC' ),
) );

if( ! $articles ) {
    return;
}

$wrapper = array( 'class' => 'section kpt-latest-articles' );
$anchor = sanitize_title( $attributes['anchor'] ?? '' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}

$heading = trim( $attributes['heading'] );

// use the site's posts page unless the editor chose another destination
$archive_url = esc_url( $attributes['archiveUrl'] );
if( ! $archive_url ) {
    $posts_page = (int) get_option( 'page_for_posts' );
    if( 'posts' === get_option( 'show_on_front' ) ) {
        $archive_url = home_url( '/' );
    } elseif( $posts_page && 'publish' === get_post_status( $posts_page ) ) {
        $archive_url = get_permalink( $posts_page );
    }
}
?>

<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $heading || $archive_url ) : ?>
        <header class="kpt-latest-articles-header">
            <?php if( $heading ) : ?>
                <h2><?php echo esc_html( $heading ); ?></h2>
            <?php endif; ?>
            <?php if( $archive_url ) : ?>
                <a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'View All Articles', 'kpt' ); ?></a>
            <?php endif; ?>
        </header>
    <?php endif; ?>
    <?php $section_description = trim( $attributes['sectionDescription'] ?? '' ); ?>
    <?php if( '' !== $section_description ) : ?>
        <p class="kpt-section-description"><?php echo esc_html( $section_description ); ?></p>
    <?php endif; ?>
    <div class="cards">
        <?php foreach( $articles as $article ) :
            get_template_part( 'partials/content/article-card', null, array(
                'article'       => $article,
                'show_image'    => true,
                'under_heading' => (bool) $heading,
            ) );
        endforeach; ?>
    </div>
</section>
