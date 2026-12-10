<?php
/**
 * Latest Articles Block Assets
 *
 * This defines the dependencies for the Latest Articles block editor.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

return array(
    'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
    'version'      => (string) filemtime( __DIR__ . '/editor.js' ),
);
