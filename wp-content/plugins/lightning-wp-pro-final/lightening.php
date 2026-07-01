<?php

/*
  Plugin Name: Lightning WP Pro
  Plugin URI: http://www.markryancreative.com/lightning-wp
  Description: Create your WP site in a few clicks.
  Version: 2.0
  Author: Mark Ryan Creative
  Author URI: http://www.markryancreative.com
  Stable tag: 1.2
 */

// Make sure we don't expose any info if called directly
if (!function_exists('add_action')) {
    echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
    exit;
}

define('LIGHTNING_SETUP_VERSION', '0.1.0');
define('LIGHTNING_PRODUCT_ID', '335');
define('LIGHTNING_BASE_URL', 'http://markryancreative.com');
define('LIGHTNING_SECRET_KEY', 'Z04EuT50EWJOfKAiytv5OkwKuqtg6QR6');
define('LIGHTNING_SETUP__MINIMUM_WP_VERSION', '3.2');
define('LIGHTNING_SETUP__PLUGIN_URL', plugin_dir_url(__FILE__));
define('LIGHTNING_SETUP__PLUGIN_DIR', plugin_dir_path(__FILE__));


require_once LIGHTNING_SETUP__PLUGIN_DIR . 'functions.php';
require_once LIGHTNING_SETUP__PLUGIN_DIR . 'ajax.php';

/**
 * add config page
 */
function lightning_settings_menu() {
    add_options_page(__('Lightning WP'), __('Lightning WP'), 'manage_options', 'lightning-settings', 'lightning_settings_page');
}
add_action('admin_menu', 'lightning_settings_menu');

/**
 * Show settings page
 */
function lightning_settings_page(){
    if(get_option('lightning_plugin_activated', 0) == 1)
        require_once LIGHTNING_SETUP__PLUGIN_DIR . 'views/settings.php';
    else
        require_once LIGHTNING_SETUP__PLUGIN_DIR . 'views/activate.php';
}   

/**
 * Add custom JS
 * @return type
 */
function lightning_add_scripts(){
    if(!isset($_GET['page']) || $_GET['page'] !== 'lightning-settings')
        return;
    
    wp_enqueue_script('jquery');
    wp_enqueue_script('notify', LIGHTNING_SETUP__PLUGIN_URL . 'js/notify.js', array('jquery'), 1, true);
    wp_enqueue_script('velocity', LIGHTNING_SETUP__PLUGIN_URL . 'js/velocity.js', array('jquery'), 1, true);
    wp_enqueue_script('parsley', LIGHTNING_SETUP__PLUGIN_URL . 'js/parsley.min.js', array('jquery'), 1, true);
    wp_enqueue_script('material', LIGHTNING_SETUP__PLUGIN_URL . 'js/materialize.js', array('velocity'), 1);
    wp_enqueue_script('lightning-script', LIGHTNING_SETUP__PLUGIN_URL . 'js/lightning.js', array('material'), 1);
}
add_action('admin_enqueue_scripts', 'lightning_add_scripts');

/**
 * Add custom CSS
 * @return type
 */
function lightning_add_styles(){
    if(!isset($_GET['page']) || $_GET['page'] !== 'lightning-settings')
        return;
    wp_enqueue_style('material', LIGHTNING_SETUP__PLUGIN_URL . 'css/materialize.min.css');
    wp_enqueue_style('lightning-style', LIGHTNING_SETUP__PLUGIN_URL . 'css/lightning.css');
}
add_action('admin_enqueue_scripts', 'lightning_add_styles');