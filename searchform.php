<?php
/**
 * searchform.php
 *
 * This renders the site search form wherever WordPress calls it.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// each form needs its own label target
$field_id = wp_unique_id( 'kpt-search-' );
$label = ( $args['aria_label'] ?? '' ) ?: __( 'Search the site', 'kpt' );
?>

<form class="kpt-search-form" role="search" aria-label="<?php echo esc_attr( $label ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Search terms', 'kpt' ); ?></label>
    <input id="<?php echo esc_attr( $field_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'kpt' ); ?>" required>
    <button type="submit" aria-label="<?php esc_attr_e( 'Search', 'kpt' ); ?>">
        <?php echo KPT_Icons::render( 'search' ); // The icon renderer escapes the sprite URL. ?>
    </button>
</form>
