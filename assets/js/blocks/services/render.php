<?php
/**
 * Services Block
 *
 * This renders a list of published services.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// get the published services in the order selected for this block
$orderby = 'date' === $attributes['orderBy']
    ? array( 'date' => 'DESC', 'ID' => 'DESC' )
    : array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC' );

$services = new WP_Query( array(
    'post_type'      => 'kpt_service',
    'post_status'    => 'publish',
    'has_password'   => false,
    'posts_per_page' => min( 24, max( 1, (int) $attributes['count'] ) ),
    'orderby'        => $orderby,
    'no_found_rows'  => true,
) );

if( ! $services -> posts ) {
    return;
}

// only use an anchor when the editor has set one
$anchor = sanitize_title( $attributes['anchor'] ?? '' );
$wrapper = array( 'class' => 'section kpt-services' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}

$heading = trim( $attributes['heading'] );
$title_tag = $heading ? 'h3' : 'h2';
?>

<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $heading ) : ?>
        <h2><?php echo esc_html( $heading ); ?></h2>
    <?php endif; ?>
    <?php $section_description = trim( $attributes['sectionDescription'] ?? '' ); ?>
    <?php if( '' !== $section_description ) : ?>
        <p class="kpt-section-description"><?php echo esc_html( $section_description ); ?></p>
    <?php endif; ?>
    <div class="kpt-service-grid">
        <?php foreach( $services -> posts as $service ) :
            $id = $service -> ID;

            // pull the icon and optional link from the service record
            $icon    = KPT_Icons::render( (string) get_post_meta( $id, 'service_sprite_icon', true ) );
            $link    = get_post_meta( $id, 'service_link', true );
            $url     = esc_url( $link['url'] ?? '' );
            $title   = get_the_title( $id ) ?: __( 'Untitled service', 'kpt' );
            $excerpt = trim( wp_strip_all_tags( get_the_excerpt( $service ) ) );
            ?>
            <article class="kpt-service">
                <div class="kpt-service-content">
                    <<?php echo $title_tag; ?> class="kpt-service-title">
                        <?php if( $icon ) : ?>
                            <span class="kpt-service-icon"><?php echo $icon; // The icon renderer escapes its output. ?></span>
                        <?php endif; ?>
                        <span><?php echo esc_html( $title ); ?></span>
                    </<?php echo $title_tag; ?>>
                    <?php if( '' !== $excerpt ) : ?>
                        <p><?php echo esc_html( $excerpt ); ?></p>
                    <?php endif; ?>
                    <?php if( $url ) :
                        $label = ( $link['title'] ?? '' ) ?: __( 'Learn More', 'kpt' );
                        /* translators: 1: link label, 2: service name. */
                        $accessible_label = sprintf( __( '%1$s, %2$s', 'kpt' ), $label, $title );
                        ?>
                        <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $accessible_label ); ?>"<?php echo '_blank' === ( $link['target'] ?? '' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html( $label ); ?>
                            <span aria-hidden="true">→</span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
