<?php
//wp-automation.php 
/**
 * Plugin Name: WP Automation
 * Description: Event-driven automation for custom post types and user meta
 * Version: 1.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) {
    exit;
}

if (defined('WPA_PLUGIN_LOADED')) {
    return;
}
define('WPA_PLUGIN_LOADED', true);

if (isset($GLOBALS['wpa_main_loaded']) && $GLOBALS['wpa_main_loaded'] === true) {
    return;
}
$GLOBALS['wpa_main_loaded'] = true;

define('WPA_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('WPA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPA_AUTOMATIONS_DIR', WPA_PLUGIN_PATH . 'automations/');
define('WPA_ACTIONS_DIR', WPA_PLUGIN_PATH . 'actions/');

// Load core includes (only from plugin)
foreach (glob(WPA_PLUGIN_PATH . 'includes/*.php') as $file) {
    require_once $file;
}

// Load actions from plugin AND theme
function wpa_load_actions_from_directories() {
    $dirs = [
        WPA_ACTIONS_DIR,
        get_stylesheet_directory() . '/wp-automation/actions/',
        get_template_directory() . '/wp-automation/actions/',
    ];
    foreach ($dirs as $dir) {
        if (is_dir($dir)) {
            foreach (glob($dir . '*.php') as $file) {
                require_once $file;
            }
        }
    }
}
wpa_load_actions_from_directories(); // Called once, before loader initialisation

// Initialize the plugin (the loader will scan multiple automation directories)
add_action('plugins_loaded', function() {
    static $initialized = false;
    if ($initialized) return;
    $initialized = true;
    
    $loader = new WPA_Automation_Loader();
    $loader->load_automations();
});