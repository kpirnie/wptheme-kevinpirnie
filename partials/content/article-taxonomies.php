<?php
/**
 * partials/content/article-taxonomies.php
 *
 * This renders the article's category and tag links.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

$taxonomies = array(
    'category' => __( 'Categories', 'kpt' ),
    'post_tag' => __( 'Tags', 'kpt' ),
);

foreach( $taxonomies as $taxonomy => $label ) :
    $terms = get_the_terms( get_the_ID( ), $taxonomy );
    if( ! $terms || is_wp_error( $terms ) ) {
        continue;
    }
    ?>
    <nav class="article-taxonomy" aria-label="<?php echo esc_attr( $label ); ?>">
        <p><?php echo esc_html( $label ); ?></p>
        <ul class="article-taxonomy-links">
            <?php foreach( $terms as $term ) :
                $link = get_term_link( $term );
                if( is_wp_error( $link ) ) {
                    continue;
                }
                ?>
                <li><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $term -> name ); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endforeach;
