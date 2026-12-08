<?php
/**
 * partials/content/home-hero.php
 *
 * This renders the editable homepage introduction.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// use the default copy until the theme settings are saved
$hero = wp_parse_args( get_option( 'kpt_home_hero', array( ) ), KPT::home_hero_defaults( ) );
$portrait = ! empty( $hero['portrait'] ) ? wp_get_attachment_image( (int) $hero['portrait'], 'large', false, array(
    'class'         => 'home-hero-portrait',
    'loading'       => 'eager',
    'fetchpriority' => 'high',
) ) : '';

// hold the buttons that have a destination
$buttons = array( );
foreach( array( 'projects' => __( 'View My Projects', 'kpt' ), 'contact' => __( 'Get in Touch', 'kpt' ) ) as $key => $label ) {
    $link = $hero[$key] ?? array( );
    $url = esc_url( $link['url'] ?? '' );

    if( $url ) {
        $buttons[$key] = array(
            'url'     => $url,
            'label'   => ( $link['title'] ?? '' ) ?: $label,
            'new_tab' => '_blank' === ( $link['target'] ?? '' ),
        );
    }
}
?>

<header class="home-hero section">
    <div class="home-hero-content">
        <?php if( $hero['eyebrow'] ) : ?>
            <p class="home-hero-eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
        <?php endif; ?>
        <h1>
            <?php echo esc_html( $hero['heading'] ?: ( $hero['accent'] ? '' : get_the_title( ) ) ); ?>
            <?php if( $hero['accent'] ) : ?>
                <span><?php echo esc_html( $hero['accent'] ); ?></span>
            <?php endif; ?>
        </h1>
        <?php if( $hero['intro'] ) : ?>
            <p class="home-hero-intro"><?php echo esc_html( $hero['intro'] ); ?></p>
        <?php endif; ?>
        <?php if( $buttons ) : ?>
            <div class="home-hero-actions">
                <?php foreach( $buttons as $key => $button ) : ?>
                    <a class="home-hero-button<?php echo 'projects' === $key ? ' home-hero-primary' : ''; ?>"
                        href="<?php echo esc_url( $button['url'] ); ?>"<?php echo $button['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?php echo esc_html( $button['label'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php if( $portrait ) : ?>
        <?php echo $portrait; // WordPress renders and escapes the attachment markup. ?>
    <?php else : ?>
        <div class="home-hero-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
</header>
