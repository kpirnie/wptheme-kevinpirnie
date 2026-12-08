<?php
/**
 * partials/content/archive-hero.php
 *
 * This finds the newest published article for the current listing.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

global $wp_query;

// keep the archive or search filters while looking across every results page
$query_args = $wp_query -> query_vars;
unset( $query_args['paged'], $query_args['page'], $query_args['offset'], $query_args['posts_per_archive_page'] );

// a static posts page may still have its page selector in the query
if( is_home( ) && $wp_query -> is_posts_page ) {
    unset( $query_args['page_id'], $query_args['pagename'] );
}

$post_types = $query_args['post_type'] ?? '';
$latest_id = 0;

// a filter that explicitly excludes articles should leave the archive hero empty
if( empty( $post_types ) || 'any' === $post_types || in_array( 'post', (array) $post_types, true ) ) {
    $latest = new WP_Query( array_merge( $query_args, array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 1,
        'nopaging'            => false,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
        'orderby'             => array( 'date' => 'DESC', 'ID' => 'DESC' ),
        'fields'              => 'ids',
    ) ) );
    $latest_id = (int) ( $latest -> posts[0] ?? 0 );
}

// give each listing its own heading
$title = __( 'Articles', 'kpt' );
if( is_search( ) ) {
    /* translators: %s is the visitor's search term. */
    $title = sprintf( __( 'Search results for “%s”', 'kpt' ), get_search_query( false ) );
} elseif( is_archive( ) ) {
    $title = wp_strip_all_tags( get_the_archive_title( ) );
}

get_template_part( 'partials/content/hero', null, array(
    'title'    => $title,
    'post_id'  => $latest_id,
    'featured' => (bool) $latest_id,
) );
