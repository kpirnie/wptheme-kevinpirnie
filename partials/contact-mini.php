<?php
/**
 * partials/contact-mini.php
 *
 * This renders the mini contact form.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// setup the form and reCAPTCHA settings
$preview = defined( 'REST_REQUEST' ) && REST_REQUEST;
$form_id = wp_unique_id( 'kpt-contact-mini-' );
$settings = (array) maybe_unserialize( get_option( 'kptheme_settings', array( ) ) );
$site_key = $settings['kpt_recaptcha_site_key'] ?? '';
$protected = ! empty( $settings['kpt_recaptcha_secret_key'] );
$success = ! $preview && '1' === ( $_GET['contact_success'] ?? '' );

// keep reCAPTCHA out of the editor preview
if( ! $preview ) {
    $dependencies = array( );

    if( $protected && $site_key ) {
        wp_enqueue_script( 'kpt-recaptcha', add_query_arg( 'render', $site_key, 'https://www.google.com/recaptcha/api.js' ), array( ), null, true );
        $dependencies[] = 'kpt-recaptcha';
    }

    wp_enqueue_script( 'kpt-contact', get_template_directory_uri( ) . '/assets/js/contact.js', $dependencies, (string) filemtime( KPT_PATH . 'assets/js/contact.js' ), true );
}

// setup the privacy policy and block wrapper
$privacy_url = get_privacy_policy_url( ) ?: home_url( '/about-kevin-pirnie/privacy-policy/' );
$wrapper = array( 'class' => 'kpt-contact kpt-contact-mini' );
$anchor = sanitize_title( $args['anchor'] ?? '' );

if( $anchor ) {
    $wrapper['id'] = $anchor;
}
?>

<div <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $success ) : ?>
        <p class="kpt-contact-success" role="status"><?php esc_html_e( 'Thank you. Your message has been received.', 'kpt' ); ?></p>
    <?php endif; ?>

    <?php if( ! $preview && $protected && ! $site_key ) : ?>
        <p><?php esc_html_e( 'The contact form is temporarily unavailable.', 'kpt' ); ?></p>
    <?php else : ?>
        <form id="<?php echo esc_attr( $form_id ); ?>" method="post"<?php if( $protected && ! $preview ) : ?> data-recaptcha-key="<?php echo esc_attr( $site_key ); ?>"<?php endif; ?>>
            <?php if( ! $preview ) : ?>
                <input type="hidden" name="kpt_contact_submit" value="1">
                <input type="hidden" name="kpt_contact_nonce" value="<?php echo esc_attr( wp_create_nonce( 'kpt_contact_form' ) ); ?>">
                <input type="hidden" name="form_token" value="<?php echo esc_attr( base64_encode( (string) time( ) ) ); ?>">

                <div class="kpt-contact-trap" aria-hidden="true">
                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                    <input type="text" name="company_name" tabindex="-1" autocomplete="off">
                </div>
            <?php endif; ?>

            <fieldset<?php echo $preview ? ' disabled' : ''; ?>>
                <legend class="screen-reader-text"><?php esc_html_e( 'Contact details', 'kpt' ); ?></legend>

                <div class="kpt-contact-fields">
                    <label class="screen-reader-text" for="<?php echo esc_attr( $form_id . '-name' ); ?>">
                        <?php esc_html_e( 'Full Name', 'kpt' ); ?>
                    </label>
                    <input type="text" id="<?php echo esc_attr( $form_id . '-name' ); ?>" name="full_name" placeholder="<?php esc_attr_e( 'Your Name', 'kpt' ); ?>" autocomplete="name" required>

                    <label class="screen-reader-text" for="<?php echo esc_attr( $form_id . '-email' ); ?>">
                        <?php esc_html_e( 'Email Address', 'kpt' ); ?>
                    </label>
                    <input type="email" id="<?php echo esc_attr( $form_id . '-email' ); ?>" name="email" placeholder="<?php esc_attr_e( 'Your Email', 'kpt' ); ?>" autocomplete="email" required>
                    <label class="screen-reader-text" for="<?php echo esc_attr( $form_id . '-phone' ); ?>">
                        <?php esc_html_e( 'Phone Number', 'kpt' ); ?>
                    </label>
                    <input type="tel" id="<?php echo esc_attr( $form_id . '-phone' ); ?>" name="phone" placeholder="<?php esc_attr_e( 'Your Phone', 'kpt' ); ?>" autocomplete="tel">
                    <label class="screen-reader-text" for="<?php echo esc_attr( $form_id . '-message' ); ?>">
                        <?php esc_html_e( 'Message', 'kpt' ); ?>
                    </label>
                    <textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>" name="message" rows="3" placeholder="<?php esc_attr_e( 'Your Message', 'kpt' ); ?>" required></textarea>
                </div>

                <div class="kpt-contact-consent">
                    <input id="<?php echo esc_attr( $form_id . '-consent' ); ?>" name="privacy_consent" type="checkbox" value="1" required>
                    <label for="<?php echo esc_attr( $form_id . '-consent' ); ?>">
                        <?php esc_html_e( 'I agree to the', 'kpt' ); ?>
                        <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'kpt' ); ?></a>.
                    </label>
                </div>

                <?php if( $protected && ! $preview ) : ?>
                    <input type="hidden" name="g-recaptcha-response">
                    <p class="kpt-contact-note"><?php esc_html_e( 'This site is protected by reCAPTCHA.', 'kpt' ); ?></p>
                    <p class="kpt-contact-error" role="alert" hidden><?php esc_html_e( 'Verification could not be completed. Please try again.', 'kpt' ); ?></p>
                <?php endif; ?>

                <button type="submit"><?php esc_html_e( 'Send Message', 'kpt' ); ?></button>
            </fieldset>
        </form>
    <?php endif; ?>
</div>