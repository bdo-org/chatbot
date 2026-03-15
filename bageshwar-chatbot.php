<?php
/**
 * Plugin Name: Bageshwar Chatbot
 * Description: Embeds the Bageshwar Dham chatbot widget.
 * Version: 0.1.0
 */

if (!defined('ABSPATH')) {
  exit;
}

$bageshwar_chatbot_shortcode_used = false;

function bageshwar_chatbot_get_base_url() {
  $base_url = get_option('bageshwar_chatbot_base_url', '');
  if (empty($base_url)) {
    $base_url = 'https://your-chatbot-domain.example';
  }
  return esc_url($base_url);
}

function bageshwar_chatbot_enqueue_assets() {
  $base_url = bageshwar_chatbot_get_base_url();
  if (empty($base_url)) {
    return;
  }
  wp_enqueue_style(
    'bageshwar-chatbot-style',
    $base_url . '/static/chatbot.css',
    array(),
    '0.1.0'
  );
  wp_enqueue_script(
    'bageshwar-chatbot-script',
    $base_url . '/static/chatbot.js',
    array(),
    '0.1.0',
    true
  );
  wp_add_inline_script(
    'bageshwar-chatbot-script',
    'window.BAGESHWAR_CHATBOT_BASE_URL = "' . esc_js($base_url) . '";',
    'before'
  );
}
add_action('wp_enqueue_scripts', 'bageshwar_chatbot_enqueue_assets');

function bageshwar_chatbot_render_root() {
  global $bageshwar_chatbot_shortcode_used;
  if ($bageshwar_chatbot_shortcode_used) {
    return;
  }
  echo '<div id="bageshwar-chatbot-root"></div>';
}
add_action('wp_footer', 'bageshwar_chatbot_render_root');

function bageshwar_chatbot_shortcode() {
  global $bageshwar_chatbot_shortcode_used;
  $bageshwar_chatbot_shortcode_used = true;
  bageshwar_chatbot_enqueue_assets();
  return '<div id="bageshwar-chatbot-root"></div>';
}
add_shortcode('bageshwar_chatbot', 'bageshwar_chatbot_shortcode');

function bageshwar_chatbot_register_settings() {
  register_setting('bageshwar_chatbot', 'bageshwar_chatbot_base_url');
}
add_action('admin_init', 'bageshwar_chatbot_register_settings');

function bageshwar_chatbot_add_settings_page() {
  add_options_page(
    'Bageshwar Chatbot',
    'Bageshwar Chatbot',
    'manage_options',
    'bageshwar-chatbot',
    'bageshwar_chatbot_settings_page'
  );
}
add_action('admin_menu', 'bageshwar_chatbot_add_settings_page');

function bageshwar_chatbot_settings_page() {
  ?>
  <div class="wrap">
    <h1>Bageshwar Chatbot</h1>
    <form method="post" action="options.php">
      <?php settings_fields('bageshwar_chatbot'); ?>
      <table class="form-table">
        <tr>
          <th scope="row">Chatbot Base URL</th>
          <td>
            <input type="url" name="bageshwar_chatbot_base_url" value="<?php echo esc_attr(get_option('bageshwar_chatbot_base_url', '')); ?>" class="regular-text" />
            <p class="description">Example: https://chatbot.yourdomain.com</p>
          </td>
        </tr>
      </table>
      <?php submit_button(); ?>
    </form>
  </div>
  <?php
}
