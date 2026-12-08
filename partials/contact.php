<?php
/**
 * partials/contact.php
 *
 * This renders the full or compact contact form.
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

$mini = ! empty( $args['mini'] );
$preview = defined( 'REST_REQUEST' ) && REST_REQUEST;
$form_id = wp_unique_id( 'kpt-contact-' );
$settings = (array) maybe_unserialize( get_option( 'kptheme_settings', array( ) ) );
$site_key = $settings['kpt_recaptcha_site_key'] ?? '';
$protected = ! empty( $settings['kpt_recaptcha_secret_key'] );
$success = ! $preview && '1' === ( $_GET['contact_success'] ?? '' );

// keep reCAPTCHA out of the editor preview and pages without a contact form
if( ! $preview && $protected && $site_key ) {
    wp_enqueue_script( 'kpt-recaptcha', add_query_arg( 'render', $site_key, 'https://www.google.com/recaptcha/api.js' ), array( ), null, true );
    wp_enqueue_script( 'kpt-contact', get_template_directory_uri( ) . '/assets/js/contact.js', array( 'kpt-recaptcha' ), wp_get_theme( ) -> get( 'Version' ), true );
}

$privacy_url = get_privacy_policy_url( ) ?: home_url( '/about-kevin-pirnie/privacy-policy/' );
$wrapper = array( 'class' => $mini ? 'section kpt-contact kpt-contact-mini' : 'kpt-contact' );
$anchor = sanitize_title( $args['anchor'] ?? '' );
if( $anchor ) {
    $wrapper['id'] = $anchor;
}
?>

<div <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
    <?php if( $mini ) : ?>
        <h2><?php esc_html_e( 'Have a project in mind?', 'kpt' ); ?></h2>
    <?php endif; ?>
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
                    <label>
                        <?php esc_html_e( 'First name', 'kpt' ); ?>
                        <input type="text" name="first_name" autocomplete="given-name" required>
                    </label>
                    <label>
                        <?php esc_html_e( 'Last name', 'kpt' ); ?>
                        <input type="text" name="last_name" autocomplete="family-name" required>
                    </label>
                    <label<?php echo $mini ? ' class="kpt-contact-wide"' : ''; ?>>
                        <?php esc_html_e( 'Email address', 'kpt' ); ?>
                        <input type="email" name="email" autocomplete="email" required>
                    </label>
                    <?php if( ! $mini ) : ?>
                        <label>
                            <?php esc_html_e( 'Phone', 'kpt' ); ?>
                            <input type="tel" name="phone" autocomplete="tel">
                        </label>
                        <label class="kpt-contact-wide">
                            <?php esc_html_e( 'Website URL', 'kpt' ); ?>
                            <input type="url" name="url" autocomplete="url">
                        </label>
                    <?php endif; ?>
                    <label class="kpt-contact-wide">
                        <?php esc_html_e( 'Message', 'kpt' ); ?>
                        <textarea name="message" rows="<?php echo $mini ? '3' : '6'; ?>" required></textarea>
                    </label>
                </div>
                <div class="kpt-contact-consent">
                    <input id="<?php echo esc_attr( $form_id . '-consent' ); ?>" name="privacy_consent" type="checkbox" value="1" required>
                    <span>
                        <label for="<?php echo esc_attr( $form_id . '-consent' ); ?>"><?php esc_html_e( 'I agree to the privacy policy.', 'kpt' ); ?></label>
                        <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Read the Privacy Policy', 'kpt' ); ?></a>
                    </span>
                </div>
                <?php if( ! $mini ) : ?>
                    <p class="kpt-contact-note"><?php esc_html_e( 'By submitting this form, you consent to Kevin Pirnie collecting and using your contact information to respond to your inquiry and for related business purposes. Your information will be stored securely, shared only with necessary service providers, and retained as outlined in our Privacy Policy.', 'kpt' ); ?></p>
                <?php endif; ?>
                <?php if( $protected && ! $preview ) : ?>
                    <input type="hidden" name="g-recaptcha-response">
                    <p class="kpt-contact-note">
                        <?php esc_html_e( 'Protected by reCAPTCHA. Google’s', 'kpt' ); ?>
                        <a href="https://policies.google.com/privacy"><?php esc_html_e( 'Privacy Policy', 'kpt' ); ?></a>
                        <?php esc_html_e( 'and', 'kpt' ); ?>
                        <a href="https://policies.google.com/terms"><?php esc_html_e( 'Terms of Service', 'kpt' ); ?></a>
                        <?php esc_html_e( 'apply.', 'kpt' ); ?>
                    </p>
                    <p class="kpt-contact-error" role="alert" hidden><?php esc_html_e( 'Verification could not be completed. Please try again.', 'kpt' ); ?></p>
                <?php endif; ?>
                <button type="submit"><?php esc_html_e( 'Send Message', 'kpt' ); ?></button>
            </fieldset>
        </form>
    <?php endif; ?>
</div>
