<?php
/**
 * CTA Display Block
 *
 * This renders a published call to action and its buttons.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// only published CTAs can be rendered in page content
$cta_id = absint( $attributes['ctaId'] );
$cta = $cta_id ? get_post( $cta_id ) : null;
if( ! $cta || 'kpt_cta' !== $cta -> post_type || 'publish' !== $cta -> post_status || '' !== $cta -> post_password ) {
    return;
}

$title = get_the_title( $cta );
$image = get_the_post_thumbnail( $cta_id, 'articlehead', array( 'alt' => '', 'class' => 'kpt-cta-image' ) );
$body = wp_kses_post( wpautop( $cta -> post_content ) );

// read the current repeater field or the old bundled settings
$rows = get_post_meta( $cta_id, 'cta_buttons', true );
if( ! metadata_exists( 'post', $cta_id, 'cta_buttons' ) ) {
    $settings = get_post_meta( $cta_id, 'kpt_cta_settings', true );
    $rows = $settings['cta_buttons'] ?? array( );
}

$buttons = array( );
foreach( (array) $rows as $row ) {
    $link  = $row['cta_button_link'] ?? $row['cta_button'] ?? array( );
    $url   = esc_url( $link['url'] ?? '' );
    $label = $link['title'] ?? $link['text'] ?? '';
    if( ! $url || '' === trim( $label ) ) {
        continue;
    }

    $type = (int) ( $row['cta_button_type'] ?? $row['cta_type'] ?? 1 );
    $class = array(
        1 => 'kpt-cta-primary',
        2 => 'kpt-cta-secondary',
        3 => 'kpt-cta-plain',
    );

    $buttons[] = array(
        'url'     => $url,
        'label'   => $label,
        'class'   => $class[$type] ?? $class[1],
        'new_tab' => '_blank' === ( $link['target'] ?? '' ),
    );
}

$wrapper = array( 'class' => 'section kpt-cta' );
$anchor = sanitize_title( $attributes['anchor'] ?? '' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}
?>

<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <div class="kpt-cta-inner">
        <?php echo $image; // WordPress renders and escapes the attachment markup. ?>
        <div class="kpt-cta-content">
            <?php if( $title ) : ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <?php if( $body ) : ?>
                <div><?php echo $body; // Sanitized with wp_kses_post above. ?></div>
            <?php endif; ?>
        </div>
        <?php if( $buttons ) : ?>
            <div class="kpt-cta-actions">
                <?php foreach( $buttons as $button ) : ?>
                    <a class="<?php echo esc_attr( $button['class'] ); ?>"
                        href="<?php echo esc_url( $button['url'] ); ?>"<?php echo $button['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?php echo esc_html( $button['label'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
