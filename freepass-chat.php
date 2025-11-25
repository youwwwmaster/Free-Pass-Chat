<?php
/*
Plugin Name: Free Pass Chat
Plugin URI: https://freepass.asia/
Description: A simple WordPress plugin to add WhatsApp and Telegram chat widget to specific pages.
Version: 1.0
Author: Mike Art (@trueresort)
Author URI: https://freepass.asia/
*/

// Добавляем страницу настроек в меню администратора
function freepass_chat_settings_menu() {
    add_menu_page(
        'Free Pass Chat Settings',
        'Free Pass Chat',
        'manage_options',
        'freepass-chat-settings',
        'freepass_chat_settings_page',
        '',
        100
    );
}
add_action('admin_menu', 'freepass_chat_settings_menu');

// Функция для отображения страницы настроек
function freepass_chat_settings_page() {
    ?>
    <div class="wrap">
        <h1>Free Pass Chat Settings</h1>
        <form method="post" action="options.php">
            <?php
                settings_fields('freepass-chat-settings-group');
                do_settings_sections('freepass-chat-settings');
                submit_button();
            ?>
        </form>
    </div>
    <?php
}

// Регистрация настроек
function freepass_chat_register_settings() {
    register_setting('freepass-chat-settings-group', 'freepass_whatsapp_number');
    register_setting('freepass-chat-settings-group', 'freepass_telegram_username');
    register_setting('freepass-chat-settings-group', 'freepass_chat_pages');

    add_settings_section('freepass_chat_section', 'Chat Widget Settings', null, 'freepass-chat-settings');

    add_settings_field('freepass_whatsapp', 'WhatsApp Number', 'freepass_whatsapp_callback', 'freepass-chat-settings', 'freepass_chat_section');
    add_settings_field('freepass_telegram', 'Telegram Username', 'freepass_telegram_callback', 'freepass-chat-settings', 'freepass_chat_section');
    add_settings_field('freepass_pages', 'Pages to Display Widget', 'freepass_pages_callback', 'freepass-chat-settings', 'freepass_chat_section');
}
add_action('admin_init', 'freepass_chat_register_settings');

// Поле для ввода номера WhatsApp
function freepass_whatsapp_callback() {
    $whatsapp_number = get_option('freepass_whatsapp_number');
    echo '<input type="text" name="freepass_whatsapp_number" value="' . esc_attr($whatsapp_number) . '" placeholder="+66XXXXXXXXX" />';
}

// Поле для ввода имени пользователя Telegram
function freepass_telegram_callback() {
    $telegram_username = get_option('freepass_telegram_username');
    echo '<input type="text" name="freepass_telegram_username" value="' . esc_attr($telegram_username) . '" placeholder="TelegramUsername" />';
}

// Поле для выбора страниц
function freepass_pages_callback() {
    $selected_pages = get_option('freepass_chat_pages');
    $pages = get_pages();
    foreach ($pages as $page) {
        $checked = is_array($selected_pages) && in_array($page->ID, $selected_pages) ? 'checked="checked"' : '';
        echo '<input type="checkbox" name="freepass_chat_pages[]" value="' . $page->ID . '" ' . $checked . '> ' . $page->post_title . '<br>';
    }
}

// Функция для отображения виджета чата с учётом настроек
function freepass_chat_widget() {
    $whatsapp_number = get_option('freepass_whatsapp_number');
    $telegram_username = get_option('freepass_telegram_username');
    $selected_pages = get_option('freepass_chat_pages');

    if (is_page($selected_pages)) {
        echo '
        <div id="freepass-chat-widget">
            <a href="https://wa.me/' . esc_attr($whatsapp_number) . '" target="_blank"><img src="' . plugin_dir_url(__FILE__) . 'images/whatsapp.png" alt="WhatsApp"></a>
            <a href="https://t.me/' . esc_attr($telegram_username) . '" target="_blank"><img src="' . plugin_dir_url(__FILE__) . 'images/telegram.png" alt="Telegram"></a>
        </div>';
    }
}
add_action('wp_footer', 'freepass_chat_widget');
