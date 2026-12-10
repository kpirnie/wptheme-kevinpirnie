<?php
/**
 * partials/content/consent-defaults.php
 *
 * This sends the initial consent state to Google and AddToAny.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// use WordPress inline script attributes so the CSP provider can attach its nonce
$script = <<<'JS'
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () {
        window.dataLayer.push(arguments);
    };

    (function () {
        // read the visitor's cookie so this also works on cached pages
        const state = /(?:^|;\s*)kp_cookie_consent=accepted(?:;|$)/.test(document.cookie) ? 'granted' : 'denied';
        window.gtag('consent', 'default', {
            ad_storage: state,
            ad_user_data: state,
            ad_personalization: state,
            analytics_storage: state,
        });

        if (state === 'denied') {
            window.a2a_config = window.a2a_config || {};
            window.a2a_config.no_3p = 1;
        }
    })();
JS;

wp_print_inline_script_tag( $script, array( 'id' => 'kpt-consent-defaults' ) );
