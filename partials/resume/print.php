<?php
/**
 * partials/resume/print.php
 *
 * This is the standalone print document used in the resume preview.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

?>
<!doctype html>
<html <?php language_attributes( ); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html( get_the_title( ) ); ?></title>
    <?php wp_print_styles( 'kpt-resume' ); ?>
</head>
<body class="kpt-resume-print">
    <main>
        <h1><?php the_title( ); ?></h1>
        <?php get_template_part( 'partials/resume/content' ); ?>
    </main>
</body>
</html>
