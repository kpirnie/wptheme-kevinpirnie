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
?>

<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $heading ) : ?>
        <h2><?php echo esc_html( $heading ); ?></h2>
    <?php endif; ?>
    <div class="kpt-service-grid">
        <?php foreach( $services -> posts as $service ) :
            $id = $service -> ID;

            // pull the icon and optional link from the service record
            $icon_id = (int) get_post_meta( $id, 'service_icon', true );
            $icon    = $icon_id ? wp_get_attachment_image( $icon_id, 'thumbnail', false, array( 'alt' => '' ) ) : '';
            $link    = get_post_meta( $id, 'service_link', true );
            $url     = esc_url( $link['url'] ?? '' );
            $title   = get_the_title( $id ) ?: __( 'Untitled service', 'kpt' );
            ?>
            <article class="kpt-service">
                <?php // WordPress renders and escapes the attachment markup. ?>
                <div class="kpt-service-icon" aria-hidden="true"><?php echo $icon; ?></div>
                <div class="kpt-service-content">
                    <?php if( $heading ) : ?>
                        <h3><?php echo esc_html( $title ); ?></h3>
                    <?php else : ?>
                        <h2><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>
                    <?php if( $service -> post_excerpt ) : ?>
                        <p><?php echo esc_html( $service -> post_excerpt ); ?></p>
                    <?php endif; ?>
                    <?php if( $url ) :
                        $label = ( $link['title'] ?? '' ) ?: __( 'Learn More', 'kpt' );
                        /* translators: 1: link label, 2: service name. */
                        $accessible_label = sprintf( __( '%1$s, %2$s', 'kpt' ), $label, $title );
                        ?>
                        <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $accessible_label ); ?>"<?php echo '_blank' === ( $link['target'] ?? '' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html( $label ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
