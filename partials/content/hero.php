<?php
/**
 * partials/content/hero.php
 *
 * This renders the compact hero for a page or article listing.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// hide the image on password-protected content until it is unlocked
$post_id = (int) ( $args['post_id'] ?? 0 );
$image = $post_id && ! post_password_required( $post_id ) ? get_the_post_thumbnail( $post_id, 'hero', array(
    'alt'           => '',
    'class'         => 'compact-hero-image',
    'loading'       => 'eager',
    'fetchpriority' => 'high',
) ) : '';
?>

<header class="compact-hero">
    <?php echo $image; // WordPress renders and escapes the attachment markup. ?>
    <div class="compact-hero-content">
        <h1><?php echo esc_html( $args['title'] ); ?></h1>
        <?php if( ! empty( $args['featured'] ) ) : ?>
            <p class="compact-hero-label"><?php esc_html_e( 'Latest article', 'kpt' ); ?></p>
            <h2>
                <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
                    <?php echo esc_html( get_the_title( $post_id ) ?: __( 'Untitled article', 'kpt' ) ); ?>
                </a>
            </h2>
        <?php endif; ?>
        <?php if( ! empty( $args['excerpt'] ) ) : ?>
            <p class="compact-hero-excerpt"><?php echo esc_html( $args['excerpt'] ); ?></p>
        <?php endif; ?>
    </div>
    <?php if( ! is_front_page( ) ) : ?>
        <?php get_template_part( 'partials/navigation/breadcrumbs' ); ?>
    <?php endif; ?>
</header>
