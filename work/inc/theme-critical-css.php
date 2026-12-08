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
            'description' => __( 'Optional inline CSS for above-the-fold content. The main theme stylesheet remains loaded.', 'kpt' ),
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
            'description' => __( 'Enter CSS only, without style tags.', 'kpt' ),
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

        $css = $this -> sanitize_css( get_theme_mod( 'kpt_critical_css_content', '' ) );
        if( '' === $css ) {
            return;
        }

        wp_register_style( 'kpt_critical_css', false, array( ), null );
        wp_enqueue_style( 'kpt_critical_css' );
        wp_add_inline_style( 'kpt_critical_css', $css );

    }

}
