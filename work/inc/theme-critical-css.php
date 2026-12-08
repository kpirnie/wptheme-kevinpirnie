<?php
/**
 * Theme Critical CSS
 *
 * Manage optional inline critical CSS through the Customizer.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

/**
 * Class KPT_Critical_CSS
 *
 * Registers and outputs the optional critical stylesheet.
*/
class KPT_Critical_CSS {

    // only defer the compiled theme stylesheet after critical CSS is queued
    private bool $defer_theme = false;

    /**
     * init
     *
     * Register the Customizer controls and frontend styles.
     *
     * @return void
     */
    public function init( ) : void {

        add_action( 'customize_register', array( $this, 'register_settings' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 5 );
        add_filter( 'style_loader_tag', array( $this, 'defer_stylesheet' ), 10, 4 );

    }

    /**
     * register_settings
     *
     * Allow authorized users to manage the critical CSS.
     *
     * @param WP_Customize_Manager $customizer The Customizer manager.
     * @return void
     */
    public function register_settings( WP_Customize_Manager $customizer ) : void {

        $customizer -> add_section( 'kpt_critical_css', array(
            'title'       => __( 'Critical CSS', 'kpt' ),
            'description' => __( 'Inline above-the-fold CSS and defer the compiled theme stylesheet. Disable if layout shifts occur.', 'kpt' ),
            'capability'  => 'unfiltered_css',
        ) );

        $customizer -> add_setting( 'kpt_critical_css_enabled', array(
            'default'           => false,
            'capability'        => 'unfiltered_css',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'refresh',
        ) );

        $customizer -> add_control( 'kpt_critical_css_enabled', array(
            'section' => 'kpt_critical_css',
            'label'   => __( 'Enable Critical CSS', 'kpt' ),
            'type'    => 'checkbox',
        ) );

        $customizer -> add_setting( 'kpt_critical_css_content', array(
            'default'           => '',
            'capability'        => 'unfiltered_css',
            'sanitize_callback' => array( $this, 'sanitize_css' ),
            'validate_callback' => array( $this, 'validate_css' ),
            'transport'         => 'refresh',
        ) );

        $customizer -> add_control( new WP_Customize_Code_Editor_Control( $customizer, 'kpt_critical_css_content', array(
            'section'     => 'kpt_critical_css',
            'label'       => __( 'Critical CSS', 'kpt' ),
            'description' => __( 'Leave empty to use the maintained theme CSS automatically. Enter CSS only, without style tags, to override the defaults.', 'kpt' ),
            'code_type'   => 'text/css',
        ) ) );

    }

    /**
     * validate_css
     *
     * Reject markup before saving inline CSS.
     *
     * @param WP_Error $validity The current validation result.
     * @param mixed $value The submitted CSS.
     * @return WP_Error
     */
    public function validate_css( WP_Error $validity, $value ) : WP_Error {

        if( ! is_string( $value ) || false !== strpos( $value, '<' ) ) {
            $validity -> add( 'kpt_invalid_css', __( 'Enter CSS only, without HTML markup or literal less-than characters.', 'kpt' ) );
        }

        return $validity;

    }

    /**
     * sanitize_css
     *
     * Prevent HTML or style-tag injection, including at render time.
     *
     * @param mixed $value The CSS value.
     * @return string
     */
    public function sanitize_css( $value ) : string {

        return is_string( $value ) && false === strpos( $value, '<' ) ? trim( $value ) : '';

    }

    /**
     * default_css
     *
     * Assemble critical rules directly from the authored modules.
     *
     * @return string The default critical CSS.
     */
    public function default_css( ) : string {

        $modules = array( 'base', 'layout', 'header', 'heroes', 'buttons', 'cards', 'article-layout', 'portfolio', 'icons' );
        $css = array( );

        foreach( $modules as $module ) {
            $path = KPT_PATH . 'assets/css/' . $module . '.css';
            if( ! is_readable( $path ) ) {
                return '';
            }

            $source = file_get_contents( $path );
            if( false === $source || '' === trim( $source ) ) {
                return '';
            }

            $css[] = $source;
        }

        // inline CSS resolves relative URLs against the current page, not the source file
        $images = esc_url_raw( get_template_directory_uri( ) . '/assets/images/' );
        return $this -> sanitize_css( str_replace( 'url("../images/', 'url("' . $images, implode( "\n", $css ) ) ) );

    }

    /**
     * enqueue
     *
     * Output critical CSS before the main theme stylesheet.
     *
     * @return void
     */
    public function enqueue( ) : void {

        if( ! get_theme_mod( 'kpt_critical_css_enabled', false ) ) {
            return;
        }

        // keep normal loading if a compiled stylesheet is unavailable
        if( ! is_file( KPT_PATH . 'assets/css/theme.min.css' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
            return;
        }

        $saved = get_theme_mod( 'kpt_critical_css_content', '' );
        $css = is_string( $saved ) && '' === trim( $saved ) ? $this -> default_css( ) : $this -> sanitize_css( $saved );
        if( '' === $css ) {
            return;
        }

        wp_register_style( 'kpt_critical_css', false, array( ), null );
        wp_enqueue_style( 'kpt_critical_css' );
        $this -> defer_theme = wp_add_inline_style( 'kpt_critical_css', $css );

    }

    /**
     * defer_stylesheet
     *
     * Defer only the compiled theme CSS, with a no-JavaScript fallback.
     *
     * @param string $html The stylesheet tag.
     * @param string $handle The stylesheet handle.
     * @param string $href The stylesheet URL.
     * @param string $media The stylesheet media.
     * @return string
     */
    public function defer_stylesheet( string $html, string $handle, string $href, string $media ) : string {

        if( ! $this -> defer_theme || 'kpt_theme' !== $handle || 'all' !== $media ) {
            return $html;
        }

        $tag = new WP_HTML_Tag_Processor( $html );
        if( ! $tag -> next_tag( 'link' ) ) {
            return $html;
        }

        $tag -> set_attribute( 'media', 'print' );
        $tag -> set_attribute( 'data-kpt-deferred', 'true' );

        $fallback = new WP_HTML_Tag_Processor( $html );
        if( $fallback -> next_tag( 'link' ) ) {
            $fallback -> remove_attribute( 'id' );
        }

        return $tag -> get_updated_html( ) . '<noscript>' . $fallback -> get_updated_html( ) . '</noscript>';

    }

}
