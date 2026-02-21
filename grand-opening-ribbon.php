<?php
/**
 * Plugin Name: Grand Opening Ribbon
 * Plugin URI: https://example.com/grand-opening-ribbon
 * Description: A premium grand opening effect with a virtual ribbon cutting ceremony.
 * Version: 1.0.0
 * Author: Antigravity
 * Text Domain: grand-opening-ribbon
 */

if (!defined('ABSPATH')) exit;

define('GOR_VERSION', '1.0.0');
define('GOR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GOR_PLUGIN_URL', plugin_dir_url(__FILE__));

class Grand_Opening_Ribbon {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        if (is_admin()) {
            require_once GOR_PLUGIN_DIR . 'includes/class-admin-settings.php';
        }
    }

    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('wp_footer', array($this, 'render_ribbon_markup'));
        add_action('plugins_loaded', array($this, 'init_admin'));
    }

    public function init_admin() {
        if (is_admin()) {
            GOR_Admin_Settings::get_instance();
        }
    }

    public function get_settings() {
        $defaults = array(
            'enabled' => 'no',
            'animation_type' => 'ribbon',
            'ribbon_color' => '#d63031',
            'bow_color' => '#f1c40f',
            'text_color' => '#ffffff',
            'overlay_bg' => 'rgba(0,0,0,0.9)',
            'title' => 'УРОЧИСТЕ ВІДКРИТТЯ',
            'subtitle' => 'Натисніть на стрічку, щоб відкрити сайт',
            'once_per_session' => 'yes',
            'enable_confetti' => 'yes',
            'home_only' => 'no'
        );
        return array_merge($defaults, (array) get_option('gor_settings', array()));
    }

    public function enqueue_frontend_assets() {
        $settings = $this->get_settings();
        if ($settings['enabled'] !== 'yes') return;

        // Skip if cookie exists (already cut)
        if (isset($_COOKIE['gor_ribbon_cut']) && $_COOKIE['gor_ribbon_cut'] === 'true') {
            return;
        }
        
        // Home only check
        if ($settings['home_only'] === 'yes' && !is_front_page() && !is_home()) {
            return;
        }

        wp_enqueue_style('gor-ribbon-style', GOR_PLUGIN_URL . 'public/css/ribbon.css', array(), GOR_VERSION);
        wp_enqueue_script('gor-ribbon-script', GOR_PLUGIN_URL . 'public/js/ribbon.js', array('jquery'), GOR_VERSION, true);

        // Pass settings to JS
        wp_localize_script('gor-ribbon-script', 'gor_settings', array(
            'animation_type' => $settings['animation_type'],
            'once_per_session' => $settings['once_per_session'],
            'confetti' => $settings['enable_confetti'],
        ));
    }

    public function render_ribbon_markup() {
        $settings = $this->get_settings();
        if ($settings['enabled'] !== 'yes') return;

        // Skip if cookie exists
        if (isset($_COOKIE['gor_ribbon_cut']) && $_COOKIE['gor_ribbon_cut'] === 'true') {
            return;
        }

        // Home only check
        if ($settings['home_only'] === 'yes' && !is_front_page() && !is_home()) {
            return;
        }

        $type         = $settings['animation_type'];
        $ribbon_color = $settings['ribbon_color'];
        $bow_color    = $settings['bow_color'];
        $text_color   = $settings['text_color'];
        $title        = $settings['title'];
        $subtitle     = $settings['subtitle'];

        ?>
        <div id="gor-ribbon-overlay" class="gor-overlay gor-type-<?php echo esc_attr($type); ?>">
            <style>
                :root {
                    --gor-ribbon-color: <?php echo esc_attr($ribbon_color); ?>;
                    --gor-bow-color: <?php echo esc_attr($bow_color); ?>;
                    --gor-text-color: <?php echo esc_attr($text_color); ?>;
                    --gor-overlay-bg: <?php echo !empty($settings['overlay_bg']) ? esc_attr($settings['overlay_bg']) : 'rgba(0,0,0,0.85)'; ?>;
                }
            </style>
            
            <div class="gor-content">
                <h1 class="gor-title"><?php echo esc_html($title); ?></h1>
                <p class="gor-subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php if ($type === 'fireworks'): ?>
                    <button id="gor-launch-btn" class="gor-btn" style="background: var(--gor-bow-color); color: #000;">Почати!</button>
                <?php endif; ?>
            </div>

            <?php if ($type === 'ribbon'): ?>
                <div class="gor-ribbon-container">
                    <div class="gor-ribbon-left"></div>
                    <div class="gor-bow">
                        <div class="gor-bow-top-left"></div>
                        <div class="gor-bow-top-right"></div>
                        <div class="gor-bow-center"></div>
                    </div>
                    <div class="gor-ribbon-right"></div>
                </div>
                <div class="gor-scissors">✂️</div>
            <?php else: ?>
                <canvas id="gor-fireworks-canvas"></canvas>
            <?php endif; ?>
        </div>
        <?php
    }
}

Grand_Opening_Ribbon::get_instance();
