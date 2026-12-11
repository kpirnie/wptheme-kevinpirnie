<?php
/**
 * Article Quick Edit
 *
 * Adds the article excerpt to the WordPress Posts list quick editor.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

/**
 * KPT_Quick_Edit
 *
 * Integrates article excerpts with the native WordPress quick editor.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/
class KPT_Quick_Edit {

    /**
     * init
     *
     * Wire up the editor, row data, and native save integration.
     *
     * @since 8.4
     * @access public
     * @return void
    */
    public function init( ) : void {

        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_editor' ) );
        add_action( 'add_inline_data', array( $this, 'render_excerpt_data' ) );
        add_filter( 'wp_insert_post_data', array( $this, 'save_excerpt' ), 10, 2 );

    }

    /**
     * enqueue_editor
     *
     * Load the Quick Edit extension on the Posts list.
     *
     * @since 8.4
     * @access public
     * @param string $hook The current admin page hook.
     * @return void
    */
    public function enqueue_editor( string $hook ) : void {

        if( 'edit.php' !== $hook || 'post' !== ( get_current_screen( ) -> post_type ?? '' ) ) {
            return;
        }

        $path = 'assets/js/quick-edit.js';
        wp_enqueue_script( 'kpt-quick-edit', get_template_directory_uri( ) . '/' . $path, array( 'inline-edit-post' ), (string) filemtime( KPT_PATH . $path ), true );
        wp_localize_script( 'kpt-quick-edit', 'kptQuickEdit', array( 'excerptLabel' => __( 'Excerpt', 'kpt' ) ) );

    }

    /**
     * render_excerpt_data
     *
     * Include the saved excerpt in each editable article row.
     *
     * @since 8.4
     * @access public
     * @param WP_Post $post The article being rendered.
     * @return void
    */
    public function render_excerpt_data( WP_Post $post ) : void {

        if( 'post' === $post -> post_type && current_user_can( 'edit_post', $post -> ID ) ) {
            // encode as JSON so markup and line breaks survive the round trip
            echo '<script type="application/json" class="kpt-inline-excerpt">' . wp_json_encode( $post -> post_excerpt, JSON_HEX_TAG ) . '</script>';
        }

    }

    /**
     * save_excerpt
     *
     * Apply the submitted excerpt during WordPress's authorized inline save.
     *
     * @since 8.4
     * @access public
     * @param array $data The slashed post data about to be saved.
     * @param array $postarr The post fields passed to WordPress.
     * @return array The post data with the edited excerpt.
    */
    public function save_excerpt( array $data, array $postarr ) : array {

        if( ! doing_action( 'wp_ajax_inline-save' ) || 'post' !== ( $data['post_type'] ?? '' ) || ! is_string( $_POST['kpt_quick_excerpt'] ?? null ) ) {
            return $data;
        }

        $post_id = (int) ( $postarr['ID'] ?? 0 );
        if( ! $post_id || $post_id !== (int) ( $_POST['post_ID'] ?? 0 ) || ! current_user_can( 'edit_post', $post_id ) ) {
            return $data;
        }

        // only replace the stored excerpt if the field was actually changed
        $excerpt = wp_unslash( $_POST['kpt_quick_excerpt'] );
        $stored_excerpt = wp_unslash( $data['post_excerpt'] ?? '' );
        if( str_replace( "\r\n", "\n", $excerpt ) !== str_replace( "\r\n", "\n", $stored_excerpt ) ) {
            $data['post_excerpt'] = wp_slash( wp_kses_post( $excerpt ) );
        }

        return $data;

    }

}
