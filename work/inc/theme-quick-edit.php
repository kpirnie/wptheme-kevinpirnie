<?php
/**
 * Article Quick Edit
 *
 * Adds the article excerpt and social status to the WordPress Posts editor.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

/**
 * KPT_Quick_Edit
 *
 * Integrates article excerpts and social status with the WordPress admin.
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

        // show the social status immediately after the selection checkbox
        add_filter( 'manage_post_posts_columns', function ( array $columns ) : array {
            $post_columns = array( );
            foreach( $columns as $key => $label ) {
                $post_columns[$key] = $label;
                if( 'cb' === $key ) {
                    $post_columns['social_posted'] = __( 'Posted on Social?', 'kpt' );
                }
            }

            return $post_columns;
        } );

        add_action( 'manage_post_posts_custom_column', function ( string $column, int $post_id ) : void {
            if( 'social_posted' === $column ) {
                $posted = filter_var( get_post_meta( $post_id, 'post_social_posted', true ), FILTER_VALIDATE_BOOLEAN );
                printf( '<span data-kpt-social-posted="%s">%s</span>', $posted ? '1' : '0', $posted ? esc_html__( 'Yes', 'kpt' ) : esc_html__( 'No', 'kpt' ) );
            }
        }, 10, 2 );

        add_action( 'quick_edit_custom_box', array( $this, 'render_social_quick_edit' ), 10, 2 );
        add_action( 'save_post_post', array( $this, 'save_social_quick_edit' ) );

        // keep the same checkbox in the full post editor
        $framework = Loader::init( );
        if( $framework ) {
            $framework -> addMetaBox( array(
                'id'         => 'kpt_post_settings',
                'title'      => __( 'Post Options', 'kpt' ),
                'post_types' => array( 'post' ),
                'context'    => 'side',
                'priority'   => 'high',
                'fields'     => array(
                    array( 'id' => 'post_social_posted', 'type' => 'checkbox', 'label' => __( 'Posted on Social?', 'kpt' ) ),
                ),
            ) );
        }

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

    /**
     * render_social_quick_edit
     *
     * Add the social status control to the Posts list quick editor.
     * @since 8.4
     * @access public
     * @param string $column The current column name.
     * @param string $post_type The current post type.
     * @return void
     */
    public function render_social_quick_edit( string $column, string $post_type ) : void {

        if( 'social_posted' !== $column || 'post' !== $post_type ) {
            return;
        }

        ?>
        <fieldset class="inline-edit-col-right">
            <div class="inline-edit-col">
                <label>
                    <span class="title"><?php esc_html_e( 'Posted on Social?', 'kpt' ); ?></span>
                    <select data-kpt-social-select>
                        <option value=""><?php esc_html_e( '— No Change —', 'kpt' ); ?></option>
                        <option value="1"><?php esc_html_e( 'Yes', 'kpt' ); ?></option>
                        <option value="0"><?php esc_html_e( 'No', 'kpt' ); ?></option>
                    </select>
                </label>
            </div>
        </fieldset>
        <?php

    }

    /**
     * save_social_quick_edit
     *
     * Save an explicit social status from WordPress's authorized inline save.
     * @since 8.4
     * @access public
     * @param int $post_id The post being saved.
     * @return void
     */
    public function save_social_quick_edit( int $post_id ) : void {

        $value = $_POST['kpt_social_posted'] ?? null;
        if( ! doing_action( 'wp_ajax_inline-save' ) || ! in_array( $value, array( '0', '1' ), true ) ) {
            return;
        }

        // the native inline save has already checked its nonce for this request
        if( $post_id !== (int) ( $_POST['post_ID'] ?? 0 ) || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        update_post_meta( $post_id, 'post_social_posted', '1' === $value );

    }

}
