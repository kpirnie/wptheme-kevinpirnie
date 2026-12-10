<?php
/**
 * Portfolio Project Hero
 *
 * This displays the featured screenshot behind the project title.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

defined( 'ABSPATH' ) || die( 'No direct script access allowed' );
?>

<header class="compact-hero portfolio-project-hero">
    <?php echo $args['backdrop']; // WordPress renders and escapes the attachment markup. ?>
    <div class="portfolio-project-heading">
        <?php get_template_part( 'partials/navigation/breadcrumbs' ); ?>
        <h1><?php echo esc_html( $args['title'] ); ?></h1>
    </div>
    <a class="portfolio-project-screenshot-link" href="<?php echo esc_url( $args['screenshot_url'] ); ?>" target="_blank" rel="noopener">
        <?php esc_html_e( 'View Full Screenshot', 'kpt' ); ?>
        <span aria-hidden="true">↗</span>
    </a>
    <dialog class="portfolio-project-screenshot-dialog" aria-label="<?php esc_attr_e( 'Full project screenshot', 'kpt' ); ?>">
        <form method="dialog">
            <button type="submit" autofocus><?php esc_html_e( 'Close', 'kpt' ); ?></button>
        </form>
        <img alt="<?php echo esc_attr( $args['title'] ); ?>">
    </dialog>
</header>
