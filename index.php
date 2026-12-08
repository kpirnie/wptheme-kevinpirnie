<?php
/**
 * index.php
 *
 * This is the fallback template for the theme.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// pull in the header
get_header( );

// pull in the current listing
get_template_part( 'partials/content/listing' );

// pull in the footer
get_footer( );
