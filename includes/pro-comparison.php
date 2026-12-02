<?php
/**
 * Native read-only Free and Pro comparison for Web Alchemy Block Hover.
 * No checkout, license checks, tracking, or installation is performed here.
 */

defined( 'ABSPATH' ) || exit;

function wabh_pro_comparison_url() {
    return admin_url( 'plugins.php?page=web-alchemy-block-hover-compare' );
}

function wabh_pro_comparison_menu() {
    add_submenu_page(
        'plugins.php',
        __( 'Compare Free and Pro', 'web-alchemy-block-hover' ),
        __( 'Compare Free and Pro', 'web-alchemy-block-hover' ),
        'manage_options',
        'web-alchemy-block-hover-compare',
        'wabh_pro_comparison_page'
    );
    // Keep the page reachable from this plugin's action link without adding a menu entry.
    remove_submenu_page( 'plugins.php', 'web-alchemy-block-hover-compare' );
}

function wabh_pro_comparison_links( $links ) {
    if ( current_user_can( 'manage_options' ) ) {
        $links['wa_compare_pro'] = sprintf(
            '<a href="%s">%s</a>',
            esc_url( wabh_pro_comparison_url() ),
            esc_html__( 'Compare Free and Pro', 'web-alchemy-block-hover' )
        );
    }
    return $links;
}

function wabh_pro_comparison_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>Web Alchemy Block Hover: <?php esc_html_e( 'Free and Pro', 'web-alchemy-block-hover' ); ?></h1>
        <h2><?php esc_html_e( 'Free', 'web-alchemy-block-hover' ); ?></h2>
        <ul class="ul-disc">
            <li><?php esc_html_e( 'Add a gentle Hover Zoom to selected Group, Cover, Image, or Media & Text blocks.', 'web-alchemy-block-hover' ); ?></li>
            <li><?php esc_html_e( 'Keep pages still with reduced motion or a touch-only primary input.', 'web-alchemy-block-hover' ); ?></li>
        </ul>
        <p><?php esc_html_e( 'The free features remain available without an account or license key.', 'web-alchemy-block-hover' ); ?></p>
        <h2>WA Premium Motion: <?php esc_html_e( 'separate paid plugin', 'web-alchemy-block-hover' ); ?></h2>
        <ul class="ul-disc">
            <li><?php esc_html_e( 'Add scroll reveal, hover lift, and press effects with configurable motion.', 'web-alchemy-block-hover' ); ?></li>
            <li><?php esc_html_e( 'Optionally apply effects to classic WooCommerce product cards.', 'web-alchemy-block-hover' ); ?></li>
        </ul>
        <p><a class="button button-primary" href="<?php echo esc_url( 'https://www.webalchemy.online/produkty/wa-premium-motion/' ); ?>"><?php esc_html_e( 'View the paid plugin', 'web-alchemy-block-hover' ); ?></a></p>
        <h2><?php esc_html_e( 'Install Pro after purchase', 'web-alchemy-block-hover' ); ?></h2>
        <ol>
            <li><?php esc_html_e( 'Download the separate Pro ZIP from your Web Alchemy account.', 'web-alchemy-block-hover' ); ?></li>
            <li><?php esc_html_e( 'In WordPress, open Plugins, select Add Plugin and then Upload Plugin. Select the Pro ZIP and activate the plugin.', 'web-alchemy-block-hover' ); ?></li>
            <li><?php esc_html_e( 'Use the individual license issued for that purchase in the Pro plugin settings.', 'web-alchemy-block-hover' ); ?></li>
        </ol>
        <p><?php esc_html_e( 'Existing Free styles stay in place. Configure Pro effects separately and avoid applying two effects to the same block.', 'web-alchemy-block-hover' ); ?></p>
    </div>
    <?php
}

if ( is_admin() ) {
    add_action( 'admin_menu', 'wabh_pro_comparison_menu' );
    add_filter(
        'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/web-alchemy-block-hover.php' ),
        'wabh_pro_comparison_links'
    );
}
