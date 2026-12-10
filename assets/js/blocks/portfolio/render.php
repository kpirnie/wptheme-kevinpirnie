<?php
/**
 * Portfolio Block
 *
 * This renders a featured project and up to six more projects.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// give each project a turn in the featured spot
$projects = get_posts( array(
    'post_type'      => 'kpt_portfolio',
    'post_status'    => 'publish',
    'has_password'   => false,
    'posts_per_page' => 7,
    'orderby'        => 'rand',
) );

if( ! $projects ) {
    return;
}

// read the saved image sizes, including the original single-size setting
$sizes = array_merge( get_intermediate_image_sizes( ), array( 'full' ) );
$featured_size = $attributes['imageSize'] ?? $attributes['featuredImageSize'];
$grid_size = $attributes['imageSize'] ?? $attributes['gridImageSize'];
$featured_size = in_array( $featured_size, $sizes, true ) ? $featured_size : 'portfolio-featured';
$grid_size = in_array( $grid_size, $sizes, true ) ? $grid_size : 'portfolio-grid';

$wrapper = array( 'class' => 'section kpt-portfolio-grid' );
if( count( $projects ) === 1 ) {
    $wrapper['class'] .= ' kpt-portfolio-grid-single';
}

$anchor = sanitize_title( $attributes['anchor'] ?? '' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}
?>

<div <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php $section_description = trim( $attributes['sectionDescription'] ?? '' ); ?>
    <?php if( '' !== $section_description ) : ?>
        <p class="kpt-section-description"><?php echo esc_html( $section_description ); ?></p>
    <?php endif; ?>
    <?php foreach( $projects as $index => $project ) :
        $id = $project -> ID;
        $featured = 0 === $index;

        // keep the first project bigger, with a longer description
        $image = get_the_post_thumbnail( $id, $featured ? $featured_size : $grid_size, array( 'alt' => '' ) );
        $title = get_the_title( $id ) ?: __( 'Untitled project', 'kpt' );
        $excerpt = wp_trim_words( $project -> post_excerpt ?: strip_shortcodes( $project -> post_content ), $featured ? 20 : 8 );
        ?>
        <a class="kpt-project<?php echo $featured ? ' kpt-project-featured' : ''; ?>" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
            <?php echo $image; // WordPress renders and escapes the attachment markup. ?>
            <div class="kpt-project-content">
                <h2><?php echo esc_html( $title ); ?></h2>
                <?php if( $excerpt ) : ?>
                    <p><?php echo esc_html( $excerpt ); ?></p>
                <?php endif; ?>
                <span class="kpt-project-action">
                    <?php esc_html_e( 'View Project', 'kpt' ); ?>
                    <span aria-hidden="true">→</span>
                </span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
