<?php
/*
Plugin Name: درگاه پرداخت دیجی‌پی برای ووکامرس
Version: 1.6.11
Description: درگاه پرداخت دیجی‌پی برای پرداخت آنلاین در فروشگاه ووکامرس
Plugin URI: https://www.mydigipay.com/developers/docs/upg/
Author: Digipay
Author URI: https://www.mydigipay.com/

*/
defined( 'ABSPATH' ) || exit;

$wc_dp_data = get_file_data(
    __FILE__,
    array( 'Version' => 'Version' ),
    'plugin'
);

define( 'WC_DP_VERSION', $wc_dp_data['Version'] );
define( 'WC_DP_PLUGIN_FILE', __FILE__ );
define( 'WC_DP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'WC_DP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Detect environment
 */
$wc_dp_env = wp_get_environment_type();
switch ( $wc_dp_env ) {
    case 'local':
        define(
            'WC_DP_UPDATE_API',
            'http://localhost:3240/wp-plugin/check-update'
        );
        break;
    case 'production':
    default:
        define(
            'WC_DP_UPDATE_API',
            'https://www.mydigipay.com/wp-plugin/check-update'
        );
        break;
}

require_once WC_DP_PLUGIN_DIR . 'includes/update.php';
include_once WC_DP_PLUGIN_DIR . '/wc-dp-gateway.php';