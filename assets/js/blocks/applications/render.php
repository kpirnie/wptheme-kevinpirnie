<?php
/**
 * Applications Block
 *
 * This renders cards for published applications.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// get the published applications in the order selected for this block
$orderby = 'date' === $attributes['orderBy']
    ? array( 'date' => 'DESC', 'ID' => 'DESC' )
    : array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC' );

$applications = new WP_Query( array(
    'post_type'      => 'kpt_application',
    'post_status'    => 'publish',
    'has_password'   => false,
    'posts_per_page' => min( 24, max( 1, (int) $attributes['count'] ) ),
    'orderby'        => $orderby,
    'no_found_rows'  => true,
) );

if( ! $applications -> posts ) {
    return;
}

// only use an anchor when the editor has set one
$anchor = sanitize_title( $attributes['anchor'] ?? '' );
$wrapper = array( 'class' => 'section kpt-applications' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}

$heading = trim( $attributes['heading'] );
$link    = esc_url( $attributes['linkUrl'] );
?>

<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $heading || $link ) : ?>
        <header class="kpt-applications-header">
            <?php if( $heading ) : ?>
                <h2><?php echo esc_html( $heading ); ?></h2>
            <?php endif; ?>
            <?php if( $link ) : ?>
                <a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $attributes['linkLabel'] ?: __( 'View All Projects', 'kpt' ) ); ?></a>
            <?php endif; ?>
        </header>
    <?php endif; ?>
    <?php $section_description = trim( $attributes['sectionDescription'] ?? '' ); ?>
    <?php if( '' !== $section_description ) : ?>
        <p class="kpt-section-description"><?php echo esc_html( $section_description ); ?></p>
    <?php endif; ?>
    <div class="kpt-application-grid">
        <?php foreach( $applications -> posts as $application ) :
            $id = $application -> ID;

            // pull the media and link from the application record
            $screenshot = get_the_post_thumbnail( $id, 'medium_large' );
            $favicon_id = absint( get_post_meta( $id, 'application_favicon', true ) );
            $icon       = $favicon_id ? wp_get_attachment_image( $favicon_id, 'full', false, array(
                'alt'   => '',
                'class' => 'kpt-application-favicon',
                'sizes' => '5rem',
            ) ) : '';
            $icon       = $icon ?: KPT_Icons::render( (string) get_post_meta( $id, 'application_sprite_icon', true ) );
            $product    = get_post_meta( $id, 'application_link', true );
            $url        = esc_url( $product['url'] ?? '' );
            $title      = get_the_title( $id ) ?: __( 'Untitled application', 'kpt' );
            $excerpt    = trim( wp_strip_all_tags( get_the_excerpt( $application ) ) );
            ?>
            <article class="kpt-application-card">
                <header class="kpt-application-card-header">
                    <?php if( $heading ) : ?>
                        <h3 class="kpt-application-title"><?php echo esc_html( $title ); ?></h3>
                    <?php else : ?>
                        <h2 class="kpt-application-title"><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>
                </header>
                <?php if( $screenshot ) : ?>
                    <div class="kpt-application-screenshot">
                        <?php echo $screenshot; // WordPress renders and escapes the attachment markup. ?>
                    </div>
                <?php endif; ?>
                <?php if( $icon || '' !== $excerpt ) : ?>
                    <div class="kpt-application-details">
                        <?php echo $icon; // The attachment and sprite renderers escape their output. ?>
                        <?php if( '' !== $excerpt ) : ?>
                            <p><?php echo esc_html( $excerpt ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if( $url ) :
                    $label = ( $product['title'] ?? '' ) ?: __( 'Learn More', 'kpt' );
                    /* translators: 1: link label, 2: application name. */
                    $accessible_label = sprintf( __( '%1$s, %2$s', 'kpt' ), $label, $title );
                    ?>
                    <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $accessible_label ); ?>"<?php echo '_blank' === ( $product['target'] ?? '' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?php echo esc_html( $label ); ?>
                        <span aria-hidden="true">→</span>
                    </a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
