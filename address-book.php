<?php
/**
 * Plugin Name: Address Book
 * Plugin URI: https://example.com/address-book
 * Description: A comprehensive address book plugin with admin panel and shortcode functionality.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: address-book
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Address_Book_Plugin')) {
    class Address_Book_Plugin {
        public function __construct() {
            $this->define_constants();
            $this->includes();
            add_action('plugins_loaded', array($this, 'init'));
            register_activation_hook(__FILE__, array($this, 'activate'));
            register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        }

        private function define_constants() {
            define('ADDRESS_BOOK_VERSION', '1.0.0');
            define('ADDRESS_BOOK_PLUGIN_URL', plugin_dir_url(__FILE__));
            define('ADDRESS_BOOK_PLUGIN_PATH', plugin_dir_path(__FILE__));
        }

        private function includes() {
            require_once ADDRESS_BOOK_PLUGIN_PATH . 'includes/class-address-book.php';
            require_once ADDRESS_BOOK_PLUGIN_PATH . 'includes/class-address-book-admin.php';
            require_once ADDRESS_BOOK_PLUGIN_PATH . 'includes/class-address-book-ajax.php';
        }

        public function init() {
            $address_book = new Address_Book();
            $address_book->init();
        }

        public function activate() {
            global $wpdb;
            $table_name = $wpdb->prefix . 'address_book';
            $charset_collate = $wpdb->get_charset_collate();
            $sql = "CREATE TABLE $table_name (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                first_name varchar(100) NOT NULL,
                last_name varchar(100) NOT NULL,
                email varchar(100) NOT NULL,
                phone varchar(20) NOT NULL,
                address text NOT NULL,
                city varchar(100) NOT NULL,
                state varchar(100) NOT NULL,
                zip_code varchar(20) NOT NULL,
                country varchar(100) NOT NULL,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) $charset_collate;";
            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql);
        }

        public function deactivate() {
            // Cleanup if needed
        }
    }

    // Initialize the plugin
    new Address_Book_Plugin();
} 