<?php
if (!defined('ABSPATH')) exit;

class GOR_Admin_Settings {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_menu() {
        add_menu_page(
            'Ribbon Settings',
            'Ribbon Effect',
            'manage_options',
            'gor-settings',
            array($this, 'render_page'),
            'dashicons-tickets-alt',
            100
        );
    }

    public function register_settings() {
        register_setting('gor_settings_group', 'gor_settings');
    }

    public function render_page() {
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
        $settings = array_merge($defaults, (array) get_option('gor_settings', array()));

        ?>
        <div class="wrap">
            <h1>🎨 Налаштування Ribbon Effect</h1>
            <form method="post" action="options.php">
                <?php settings_fields('gor_settings_group'); ?>
                
                <div class="card" style="max-width: 800px; padding: 20px;">
                    <h2>Основні Налаштування</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Увімкнути ефект?</th>
                            <td>
                                <input type="checkbox" name="gor_settings[enabled]" value="yes" <?php checked($settings['enabled'], 'yes'); ?>>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Тип ефекту</th>
                            <td>
                                <select name="gor_settings[animation_type]" id="gor_animation_type">
                                    <option value="ribbon" <?php selected($settings['animation_type'], 'ribbon'); ?>>✂️ Перерізання стрічки</option>
                                    <option value="fireworks" <?php selected($settings['animation_type'], 'fireworks'); ?>>🎆 Святковий Салют</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Тільки на головній?</th>
                            <td>
                                <input type="checkbox" name="gor_settings[home_only]" value="yes" <?php checked($settings['home_only'], 'yes'); ?>>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Показувати лише раз за сесію?</th>
                            <td>
                                <input type="checkbox" name="gor_settings[once_per_session]" value="yes" <?php checked($settings['once_per_session'], 'yes'); ?>>
                                <p class="description">Якщо увімкнено, користувач побачить стрічку лише при першому вході.</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Увімкнути конфеті?</th>
                            <td>
                                <input type="checkbox" name="gor_settings[enable_confetti]" value="yes" <?php checked($settings['enable_confetti'], 'yes'); ?>>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="card" style="max-width: 800px; padding: 20px; margin-top: 20px;">
                    <h2>Стилізація Елементів</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Колір стрічки</th>
                            <td><input type="color" name="gor_settings[ribbon_color]" value="<?php echo esc_attr($settings['ribbon_color']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Колір банта / акценту</th>
                            <td><input type="color" name="gor_settings[bow_color]" value="<?php echo esc_attr($settings['bow_color']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Колір тексту</th>
                            <td><input type="color" name="gor_settings[text_color]" value="<?php echo esc_attr($settings['text_color']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Фон заставки</th>
                            <td>
                                <input type="text" name="gor_settings[overlay_bg]" value="<?php echo esc_attr($settings['overlay_bg']); ?>" class="regular-text">
                                <p class="description">Наприклад: <code>rgba(0,0,0,0.9)</code> або <code>#000</code></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Заголовок</th>
                            <td><input type="text" name="gor_settings[title]" value="<?php echo esc_attr($settings['title']); ?>" class="large-text"></td>
                        </tr>
                        <tr>
                            <th scope="row">Підзаголовок</th>
                            <td><input type="text" name="gor_settings[subtitle]" value="<?php echo esc_attr($settings['subtitle']); ?>" class="large-text"></td>
                        </tr>
                    </table>
                </div>

                <?php submit_button('Зберегти зміни'); ?>
            </form>
        </div>
        <style>
            .card { background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
        </style>
        <?php
    }
}
