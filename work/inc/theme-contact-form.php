<?php
/**
 * Contact Form Handler
 *
 * Handles contact form submissions, storage, and email notifications
 *
 * @since 8.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin Pirnie's Theme
 */

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

use \KP\WPFieldFramework\Loader;

if ( ! class_exists( 'KPT_Contact_Form' ) ) {

    /**
     * Class KPT_Contact_Form
     *
     * Controls the contact forms and their submissions.
     *
     * @since 8.4
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin Pirnie's Theme
    */
    class KPT_Contact_Form {

        public function init() : void {
            add_action( 'init', array( $this, 'register_cpt' ) );
            add_action( 'init', array( $this, 'register_blocks' ) );
            $this -> add_settings( );
            add_action( 'template_redirect', array( $this, 'process_submission' ) );
            add_action( 'admin_menu', array( $this, 'add_admin_columns' ) );
            add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
            add_action( 'admin_action_kpt_toggle_spam', array( $this, 'handle_spam_toggle' ) );
        }

        /**
         * add_settings
         *
         * Register the existing reCAPTCHA settings with the field framework.
         *
         * @since 8.4
         * @access private
        */
        private function add_settings( ) : void {

            $framework = Loader::init( );
            if( ! $framework ) {
                return;
            }

            $framework -> addOptionsPage( array(
                'option_key' => 'kptheme_settings',
                'page_title' => __( 'Theme Options', 'kpt' ),
                'menu_title' => __( 'Theme Options', 'kpt' ),
                'capability' => 'manage_options',
                'menu_slug'  => 'theme-options',
                'icon_url'   => 'dashicons-admin-customizer',
                'sections'   => array(
                    'general' => array(
                        'title'                 => __( 'Contact Form', 'kpt' ),
                        'fields' => array(
                            array( 'id' => 'kpt_recaptcha_site_key', 'type' => 'text', 'label' => __( 'reCAPTCHA Site Key', 'kpt' ) ),
                            array( 'id' => 'kpt_recaptcha_secret_key', 'type' => 'password', 'label' => __( 'reCAPTCHA Secret Key', 'kpt' ) ),
                        ),
                    ),
                ),
            ) );

        }

        /**
         * register_blocks
         *
         * Register the contact form block.
         *
         * @since 8.4
         * @access public
        */
        public function register_blocks( ) : void {

            $base_url = get_template_directory_uri( ) . '/assets/js/';
            wp_register_script( 'kpt-contact-editor', $base_url . 'blocks/contact/editor.js', array(
                'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-server-side-render',
            ), (string) filemtime( KPT_PATH . 'assets/js/blocks/contact/editor.js' ), true );
            wp_register_style( 'kpt-contact-block', $base_url . 'blocks/contact/style.css', array( ), (string) filemtime( KPT_PATH . 'assets/js/blocks/contact/style.css' ) );
            
            // register the full contact form block
            register_block_type( 'kpt/contact-form-block', array(
                'api_version'           => 3,
                'title'                 => __( 'Contact Form', 'kpt' ),
                'category'              => 'widgets',
                'icon'                  => 'email',
                'editor_script_handles' => array( 'kpt-contact-editor' ),
                'style_handles'         => array( 'kpt-contact-block' ),
                'attributes'            => array( 'anchor' => array( 'type' => 'string' ) ),
                'supports'              => array( 'align' => array( 'wide', 'full' ), 'anchor' => true, 'html' => false ),
                'render_callback'       => function ( array $attributes ) : string {
                    ob_start( );
                    get_template_part( 'partials/contact', null, array(
                        'anchor' => $attributes['anchor'] ?? '',
                    ) );
                    return ob_get_clean( );
                },
            ) );

            // register the mini contact form block
            register_block_type( 'kpt/mini-contact-form-block', array(
                'api_version'           => 3,
                'title'                 => __( 'Mini Contact Form', 'kpt' ),
                'category'              => 'widgets',
                'icon'                  => 'email',
                'editor_script_handles' => array( 'kpt-contact-editor' ),
                'style_handles'         => array( 'kpt-contact-block' ),
                'attributes'            => array( 'anchor' => array( 'type' => 'string' ) ),
                'supports'              => array( 'anchor' => true, 'html' => false ),
                'render_callback'       => function ( array $attributes ) : string {
                    ob_start( );
                    get_template_part( 'partials/contact-mini', null, array(
                        'anchor' => $attributes['anchor'] ?? '',
                    ) );
                    return ob_get_clean( );
                },
            ) );

        }

        public function register_cpt() : void {
            register_post_type( 'kpt_contact', array(
                'labels' => array(
                    'name'               => 'Contact Submissions',
                    'singular_name'      => 'Contact Submission',
                    'add_new'            => 'Add New',
                    'add_new_item'       => 'Add New Submission',
                    'edit_item'          => 'View Submission',
                    'new_item'           => 'New Submission',
                    'all_items'          => 'All Submissions',
                    'view_item'          => 'View Submission',
                    'search_items'       => 'Search Submissions',
                    'not_found'          => 'No submissions found',
                    'not_found_in_trash' => 'No submissions found in trash',
                    'menu_name'          => 'Contact Form'
                ),
                'public'              => false,
                'show_ui'             => true,
                'show_in_menu'        => true,
                'menu_icon'           => 'dashicons-email',
                'capability_type'     => 'post',
                'capabilities'        => array(
                    'create_posts' => 'do_not_allow',
                ),
                'map_meta_cap'        => true,
                'supports'            => array( 'title' ),
                'has_archive'         => false,
                'rewrite'             => false,
                'publicly_queryable'  => false,
                'exclude_from_search' => true,
                'show_in_nav_menus'   => false,
                'show_in_rest'        => false,
            ) );

            // Register custom post status for spam
            register_post_status( 'spam', array(
                'label'                     => _x( 'Spam', 'post status', 'kpt' ),
                'public'                    => false,
                'exclude_from_search'       => true,
                'show_in_admin_all_list'    => true,
                'show_in_admin_status_list' => true,
                'label_count'               => _n_noop( 'Spam <span class="count">(%s)</span>', 'Spam <span class="count">(%s)</span>', 'kpt' ),
            ) );

        }

        public function add_admin_columns() : void {
            add_filter( 'manage_kpt_contact_posts_columns', function( $columns ) {
                $new = array();
                $new['cb'] = $columns['cb'];
                $new['title'] = 'Name';
                $new['email'] = 'Email';
                $new['phone'] = 'Phone';
                $new['date'] = $columns['date'];
                $new['spam_status'] = 'Status';
                $new['date'] = $columns['date'];
                return $new;
            } );

            add_action( 'manage_kpt_contact_posts_custom_column', function( $column, $post_id ) {
                switch ( $column ) {
                    case 'email':
                        echo esc_html( get_post_meta( $post_id, '_contact_email', true ) );
                        break;
                    case 'phone':
                        echo esc_html( get_post_meta( $post_id, '_contact_phone', true ) );
                        break;
                }
            }, 10, 2 );

            add_action( 'manage_kpt_contact_posts_custom_column', function( $column, $post_id ) {
                if ( $column === 'spam_status' ) {
                    $status = get_post_status( $post_id );
                    if ( $status === 'spam' ) {
                        echo '<span style="color: #dc3232; font-weight: bold;">⚠ Spam</span>';
                    } else {
                        echo '<span style="color: #46b450;">✓ Clean</span>';
                    }
                }
            }, 10, 2 );

            // Add row actions for spam toggle
            add_filter( 'post_row_actions', function( $actions, $post ) {
                if ( $post->post_type !== 'kpt_contact' ) {
                    return $actions;
                }

                $nonce = wp_create_nonce( 'kpt_spam_toggle_' . $post->ID );

                if ( get_post_status( $post->ID ) === 'spam' ) {
                    $actions['not_spam'] = sprintf(
                        '<a href="%s" style="color: #46b450;">Not Spam</a>',
                        esc_url( admin_url( 'admin.php?action=kpt_toggle_spam&post_id=' . $post->ID . '&mark=clean&_wpnonce=' . $nonce ) )
                    );
                } else {
                    $actions['mark_spam'] = sprintf(
                        '<a href="%s" style="color: #dc3232;">Mark as Spam</a>',
                        esc_url( admin_url( 'admin.php?action=kpt_toggle_spam&post_id=' . $post->ID . '&mark=spam&_wpnonce=' . $nonce ) )
                    );
                }

                return $actions;
            }, 10, 2 );

            // Add spam filter dropdown
            add_action( 'restrict_manage_posts', function() {
                global $typenow;
                if ( $typenow !== 'kpt_contact' ) return;

                $current = isset( $_GET['post_status'] ) ? $_GET['post_status'] : '';
                ?>
                <select name="post_status">
                    <option value="">All Statuses</option>
                    <option value="publish" <?php selected( $current, 'publish' ); ?>>Clean</option>
                    <option value="spam" <?php selected( $current, 'spam' ); ?>>Spam</option>
                </select>
                <?php
            } );

        }

        public function add_meta_boxes() : void {
            add_meta_box(
                'contact_details',
                'Submission Details',
                array( $this, 'render_meta_box' ),
                'kpt_contact',
                'normal',
                'high'
            );
        }

        public function render_meta_box( $post ) : void {
            $full_name = get_post_meta( $post->ID, '_contact_full_name', true );
            $first_name = get_post_meta( $post->ID, '_contact_first_name', true );
            $last_name = get_post_meta( $post->ID, '_contact_last_name', true );
            $email = get_post_meta( $post->ID, '_contact_email', true );
            $phone = get_post_meta( $post->ID, '_contact_phone', true );
            $url = get_post_meta( $post->ID, '_contact_url', true );
            $message = get_post_meta( $post->ID, '_contact_message', true );
            $ip = get_post_meta( $post->ID, '_contact_ip', true );
            $user_agent = get_post_meta( $post->ID, '_contact_user_agent', true );

            ?>
            <div style="padding: 10px;">
                <?php if( '' !== $full_name ) : ?>
                    <p><strong><?php esc_html_e( 'Full Name:', 'kpt' ); ?></strong> <?php echo esc_html( $full_name ); ?></p>
                <?php else : ?>
                    <p><strong>First Name:</strong> <?php echo esc_html( $first_name ); ?></p>
                    <p><strong>Last Name:</strong> <?php echo esc_html( $last_name ); ?></p>
                <?php endif; ?>
                <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
                <p><strong>Phone:</strong> <?php echo esc_html( $phone ); ?></p>
                <?php if ( $url ) : ?>
                    <p><strong>Website:</strong> <a href="<?php echo esc_url( $url ); ?>" target="_blank"><?php echo esc_html( $url ); ?></a></p>
                <?php endif; ?>
                <p><strong>Message:</strong></p>
                <div style="background: #f5f5f5; padding: 15px; border-radius: 4px;">
                    <?php echo nl2br( esc_html( $message ) ); ?>
                </div>
                <hr style="margin: 20px 0;">
                <p style="font-size: 12px; color: #666;">
                    <strong>IP Address:</strong> <?php echo esc_html( $ip ); ?><br>
                    <strong>User Agent:</strong> <?php echo esc_html( $user_agent ); ?>
                </p>
            </div>
            <?php
        }

        public function handle_spam_toggle() : void {
            // only change the status of a submission the current user can edit
            $post_id = absint( $_GET['post_id'] ?? 0 );
            $mark = sanitize_key( $_GET['mark'] ?? '' );

            if( ! $post_id || 'kpt_contact' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
                wp_die( esc_html__( 'Unauthorized', 'kpt' ), '', array( 'response' => 403 ) );
            }

            check_admin_referer( 'kpt_spam_toggle_' . $post_id );
            if( ! in_array( $mark, array( 'spam', 'clean' ), true ) ) {
                wp_die( esc_html__( 'Invalid status.', 'kpt' ), '', array( 'response' => 400 ) );
            }

            wp_update_post( array(
                'ID'          => $post_id,
                'post_status' => 'spam' === $mark ? 'spam' : 'publish',
            ) );

            wp_safe_redirect( admin_url( 'edit.php?post_type=kpt_contact' ) );
            exit;
        }

        public function process_submission() : void {

            if( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['kpt_contact_submit'] ) ) {
                return;
            }

            // make sure each submitted field is a string before reading it
            $input = array( );
            foreach( array( 'kpt_contact_nonce', 'full_name', 'first_name', 'last_name', 'email', 'phone', 'url', 'message', 'privacy_consent', 'website_url', 'company_name', 'form_token', 'g-recaptcha-response' ) as $field ) {
                $value = $_POST[$field] ?? '';
                if( ! is_string( $value ) ) {
                    wp_die( esc_html__( 'Invalid form submission.', 'kpt' ), '', array( 'response' => 400 ) );
                }
                $input[$field] = wp_unslash( $value );
            }

            if( ! wp_verify_nonce( sanitize_text_field( $input['kpt_contact_nonce'] ), 'kpt_contact_form' ) ) {
                wp_die( esc_html__( 'Security check failed', 'kpt' ), '', array( 'response' => 403 ) );
            }

            $return_url = wp_get_referer( ) ?: home_url( '/' );
            $success_url = add_query_arg( 'contact_success', '1', $return_url );

            // Rate limiting by IP
            $ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
            $rate_limit_key = 'kpt_contact_limit_' . md5( $ip );
            $submissions = get_transient( $rate_limit_key );

            if ( $submissions !== false && $submissions >= 3 ) {
                wp_die( 'Too many submissions. Please try again later.' );
            }

            set_transient( $rate_limit_key, ( $submissions ? $submissions + 1 : 1 ), HOUR_IN_SECONDS );

            // keep the hidden fields and submission timing checks in both forms
            $form_time = base64_decode( $input['form_token'], true );
            $elapsed = is_string( $form_time ) && ctype_digit( $form_time ) ? time( ) - (int) $form_time : 0;
            if( '' !== $input['website_url'] || '' !== $input['company_name'] || $elapsed < 3 ) {
                wp_safe_redirect( home_url( '/' ) );
                exit;
            }

            // Spam content patterns check
            $spam_patterns = array(
                '/\[url=/i',
                '/\[link=/i',
                '/<a\s+href/i',
                '/https?:\/\/[^\s]+\s+https?:\/\//i', // Multiple URLs
                '/viagra|cialis|casino|lottery|cryptocurrency|bitcoin|crypto wallet/i',
                '/click here.*https?:\/\//i',
                '/dear\s+(sir|madam|friend)/i',
                '/\b(SEO|backlink|rank|traffic)\b.*\b(service|offer|guarantee)/i',
            );

            // keep the full name as entered, including names with more or fewer than two parts
            $has_full_name = isset( $_POST['full_name'] );
            $first_name = sanitize_text_field( $input['first_name'] );
            $last_name = sanitize_text_field( $input['last_name'] );
            $name = $has_full_name ? sanitize_text_field( $input['full_name'] ) : $first_name . ' ' . $last_name;
            $message = sanitize_textarea_field( $input['message'] );
            $combined_content = $name . ' ' . $message;

            foreach ( $spam_patterns as $pattern ) {
                if ( preg_match( $pattern, $combined_content ) ) {
                    // Silently reject
                    wp_safe_redirect( $success_url );
                    exit;
                }
            }

            // Check for excessive URLs in message
            $url_count = preg_match_all( '/https?:\/\//i', $input['message'] );
            if ( $url_count > 2 ) {
                wp_safe_redirect( $success_url );
                exit;
            }

            // Check for Cyrillic/non-Latin characters (common in spam)
            if ( preg_match( '/[\x{0400}-\x{04FF}]/u', $combined_content ) ) {
                wp_safe_redirect( $success_url );
                exit;
            }

            // require verification whenever reCAPTCHA has been configured
            $settings = (array) maybe_unserialize( get_option( 'kptheme_settings', array( ) ) );
            $secret = $settings['kpt_recaptcha_secret_key'] ?? '';
            if( $secret ) {
                $token = sanitize_text_field( $input['g-recaptcha-response'] );
                if( '' === $token ) {
                    wp_die( esc_html__( 'reCAPTCHA verification failed', 'kpt' ), '', array( 'response' => 403 ) );
                }

                $response = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
                    'body' => array(
                        'secret'   => $secret,
                        'response' => $token,
                        'remoteip' => $ip,
                    ),
                ) );

                if( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
                    wp_die( esc_html__( 'reCAPTCHA is temporarily unavailable.', 'kpt' ), '', array( 'response' => 503 ) );
                }

                $result = json_decode( wp_remote_retrieve_body( $response ), true );
                if( empty( $result['success'] ) || 'contact_form' !== ( $result['action'] ?? '' ) || ( $result['score'] ?? 0 ) < 0.7 ) {
                    wp_die( esc_html__( 'reCAPTCHA verification failed', 'kpt' ), '', array( 'response' => 403 ) );
                }
            }

            // Sanitize inputs
            $email = sanitize_email( $input['email'] );
            $phone = sanitize_text_field( $input['phone'] );
            $url = esc_url_raw( $input['url'] );
            $privacy_consent = in_array( $input['privacy_consent'], array( '1', 'on' ), true );

            // Validate required fields
            $has_name = $has_full_name ? '' !== $name : ! empty( $first_name ) && ! empty( $last_name );
            if ( ! $has_name || empty( $email ) || empty( $message ) || ! $privacy_consent ) {
                wp_die( 'Please fill in all required fields and accept the privacy policy' );
            }

            if ( ! is_email( $email ) ) {
                wp_die( 'Please provide a valid email address' );
            }

            // Create submission post
            $post_id = wp_insert_post( array(
                'post_type' => 'kpt_contact',
                'post_title' => wp_slash( $name ),
                'post_status' => 'publish',
            ) );

            if ( $post_id ) {
                // Save meta data
                if( $has_full_name ) {
                    update_post_meta( $post_id, '_contact_full_name', wp_slash( $name ) );
                } else {
                    update_post_meta( $post_id, '_contact_first_name', wp_slash( $first_name ) );
                    update_post_meta( $post_id, '_contact_last_name', wp_slash( $last_name ) );
                }
                update_post_meta( $post_id, '_contact_email', wp_slash( $email ) );
                update_post_meta( $post_id, '_contact_phone', wp_slash( $phone ) );
                update_post_meta( $post_id, '_contact_url', wp_slash( $url ) );
                update_post_meta( $post_id, '_contact_message', wp_slash( $message ) );
                update_post_meta( $post_id, '_contact_ip', $ip );
                update_post_meta( $post_id, '_contact_user_agent', sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) ) );

                // Send email notification
                $to = get_option( 'admin_email' );
                $subject = 'New Contact Form Submission from ' . $name;
                $body = "New contact form submission:\n\n";
                $body .= "Name: {$name}\n";
                $body .= "Email: {$email}\n";
                $body .= "Phone: {$phone}\n";
                if ( $url ) {
                    $body .= "Website: {$url}\n";
                }
                $body .= "\nMessage:\n{$message}\n\n";
                $body .= "---\n";
                $body .= "View submission: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );

                $headers = array(
                    'Content-Type: text/plain; charset=UTF-8',
                    'Reply-To: ' . $email
                );

                wp_mail( $to, $subject, $body, $headers );

                // Redirect with success message
                wp_safe_redirect( $success_url );
                exit;
            }

            wp_die( 'There was an error processing your submission. Please try again.' );
        }
    }
}
