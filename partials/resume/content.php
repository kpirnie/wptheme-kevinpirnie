<?php
/**
 * partials/resume/content.php
 *
 * This renders the resume content for the page and print document.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// use the saved contact details once the page is available
if( ! post_password_required( ) ) :
    $left = get_post_meta( get_the_ID( ), 'resume_contact_left', true );
    $right = get_post_meta( get_the_ID( ), 'resume_contact_right', true );

    if( $left || $right ) : ?>
        <div class="kpt-resume-contact">
            <?php if( $left ) : ?>
                <div><?php echo wp_kses_post( $left ); ?></div>
            <?php endif; ?>
            <?php if( $right ) : ?>
                <div><?php echo wp_kses_post( $right ); ?></div>
            <?php endif; ?>
        </div>
    <?php endif;
endif;
?>

<div class="article-content kpt-resume-content">
    <?php
    the_content( );
    wp_link_pages( );
    ?>
</div>
