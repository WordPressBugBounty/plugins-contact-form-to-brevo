<?php
namespace CFB_PSD\Base;

class CFB_PSD_Integration {

    public function __construct() {
    }

    public function register() {

        /**
         * Check for Contact Form 7
         */
        add_action( 'init', array( $this, 'cfb_psd_plugin_dependencies' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'cfb_psd_register_backend_assets' ) );
        add_action( 'init', array( &$this, 'init' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'cfb_psd_pro_plugin_action_links' ) );

        /**
         * Pro upgrade admin notice (dismissible, shown once per session)
         */
        add_action( 'admin_notices', array( $this, 'cfb_psd_pro_upgrade_notice' ) );
        add_action( 'wp_ajax_cfb_psd_dismiss_pro_notice', array( $this, 'cfb_psd_dismiss_pro_notice' ) );
    }

    public function init() {
        load_plugin_textdomain( 'contactform-to-brevo', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
    }

    public function cfb_psd_plugin_dependencies() {
        if ( ! class_exists( 'WPCF7' ) ) {
            add_action( 'admin_notices', array( $this, 'cf7s_admin_notices' ) );
        }
    }

    // Registering backend JS and CSS
    public function cfb_psd_register_backend_assets() {
        wp_enqueue_script( 'cfb-psd-admin-js', CFB_PSD_URL . 'assets/admin.js', array( 'jquery' ), '1.1', true );
        wp_enqueue_style( 'cfb-psd-admin-css', CFB_PSD_URL . 'assets/admin.css', array(), '1.1', false );
    }

    public function cf7s_admin_notices() {
        $class   = 'notice notice-error';
        $message = __( 'Contact Form to Brevo requires Contact form 7 to be installed and active.', 'contactform-to-brevo' );
        printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $message ) );
    }


    /**
     * Render the pro upgrade notice in the admin.
     * Shown once every 7 days per user (stored in user meta).
     */
    public function cfb_psd_pro_upgrade_notice() {
        $user_id      = get_current_user_id();
        $dismissed_at = (int) get_user_meta( $user_id, '_cfb_psd_pro_notice_dismissed', true );
        $snooze_days  = 7;

        // Don't show if dismissed within the snooze window
        if ( $dismissed_at && ( time() - $dismissed_at ) < ( $snooze_days * DAY_IN_SECONDS ) ) {
            return;
        }
        ?>
        <div id="cfb-psd-pro-notice">
            <button class="cfb-notice-close" title="<?php esc_attr_e( 'Dismiss', 'contactform-to-brevo' ); ?>" aria-label="<?php esc_attr_e( 'Dismiss', 'contactform-to-brevo' ); ?>">&#x2715;</button>

            <div class="cfb-notice-icon">⚡</div>

            <div class="cfb-notice-body">
                <strong><?php esc_html_e( 'Supercharge your Brevo integration — Go Pro!', 'contactform-to-brevo' ); ?></strong>
                <p><?php esc_html_e( 'Unlock advanced features and send smarter with Contact Form to Brevo Pro.', 'contactform-to-brevo' ); ?></p>
                <div class="cfb-notice-features">
                    <span>✓ <?php esc_html_e( 'Custom field mapping', 'contactform-to-brevo' ); ?></span>
                    <span>✓ <?php esc_html_e( 'Multiple lists', 'contactform-to-brevo' ); ?></span>
                    <span>✓ <?php esc_html_e( 'Double opt-in', 'contactform-to-brevo' ); ?></span>
                    <span>✓ <?php esc_html_e( 'Priority support', 'contactform-to-brevo' ); ?></span>
                </div>
            </div>

            <div class="cfb-notice-cta">
                <a href="https://prosoftdesigns.com/products/" target="_blank" class="cfb-upgrade-btn">
                    🚀 <?php esc_html_e( 'Upgrade to Pro', 'contactform-to-brevo' ); ?>
                </a>
                <button class="cfb-notice-dismiss-text">
                    <?php
                    printf(
                        /* translators: %d: number of days */
                        esc_html__( 'Remind me in %d days', 'contactform-to-brevo' ),
                        $snooze_days
                    );
                    ?>
                </button>
            </div>
        </div>
        <?php
    }

    /**
     * AJAX handler to record dismissal timestamp in user meta.
     */
    public function cfb_psd_dismiss_pro_notice() {
        check_ajax_referer( 'cfb_psd_dismiss_nonce', 'nonce' );
        update_user_meta( get_current_user_id(), '_cfb_psd_pro_notice_dismissed', time() );
        wp_die();
    }

    /**
     * Plugin action links — styled "Go Pro" badge next to "Deactivate".
     */
    public function cfb_psd_pro_plugin_action_links( $links ) {
        $pro_link = '<a href="https://prosoftdesigns.com/products/" target="_blank" class="cfb-action-pro-link">⚡ '
            . esc_html__( 'Go Pro', 'contactform-to-brevo' )
            . '</a>';

        // Prepend so it appears first in the action links row
        array_unshift( $links, $pro_link );

        return $links;
    }
}