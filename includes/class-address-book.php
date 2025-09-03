<?php
/**
 * Main Address Book Class
 */
class Address_Book {
    
    public function __construct() {
        // Constructor
    }
    
    public function init() {
        // Initialize admin functionality
        if (is_admin()) {
            $admin = new Address_Book_Admin();
            $admin->init();
        }
        
        // Initialize AJAX handlers
        $ajax = new Address_Book_Ajax();
        $ajax->init();
        
        // Register shortcode
        add_shortcode('address_book', array($this, 'address_book_shortcode'));
        
        // Enqueue frontend assets
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'address-book-frontend',
            ADDRESS_BOOK_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            ADDRESS_BOOK_VERSION
        );
        
        wp_enqueue_script(
            'address-book-frontend',
            ADDRESS_BOOK_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            ADDRESS_BOOK_VERSION,
            true
        );
        
        wp_localize_script('address-book-frontend', 'address_book_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('address_book_nonce')
        ));
    }
    
    /**
     * Shortcode to display address book
     */
    public function address_book_shortcode($atts) {
        $atts = shortcode_atts(array(
            'limit' => 10,
            'orderby' => 'first_name',
            'order' => 'ASC'
        ), $atts);
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        $limit = intval($atts['limit']);
        $orderby = sanitize_text_field($atts['orderby']);
        $order = sanitize_text_field($atts['order']);
        
        // Validate orderby
        $allowed_orderby = array('first_name', 'last_name', 'email', 'city', 'created_at');
        if (!in_array($orderby, $allowed_orderby)) {
            $orderby = 'first_name';
        }
        
        // Validate order
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        $addresses = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name ORDER BY $orderby $order LIMIT %d",
                $limit
            )
        );
        
        if (empty($addresses)) {
            return '<p>' . __('No addresses found.', 'address-book') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="address-book-frontend">
            <table class="address-book-table">
                <thead>
                    <tr>
                        <th><?php _e('Name', 'address-book'); ?></th>
                        <th><?php _e('Email', 'address-book'); ?></th>
                        <th><?php _e('Phone', 'address-book'); ?></th>
                        <th><?php _e('Address', 'address-book'); ?></th>
                        <th><?php _e('City', 'address-book'); ?></th>
                        <th><?php _e('State', 'address-book'); ?></th>
                        <th><?php _e('ZIP Code', 'address-book'); ?></th>
                        <th><?php _e('Country', 'address-book'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($addresses as $address): ?>
                        <tr>
                            <td><?php echo esc_html($address->first_name . ' ' . $address->last_name); ?></td>
                            <td><?php echo esc_html($address->email); ?></td>
                            <td><?php echo esc_html($address->phone); ?></td>
                            <td><?php echo esc_html($address->address); ?></td>
                            <td><?php echo esc_html($address->city); ?></td>
                            <td><?php echo esc_html($address->state); ?></td>
                            <td><?php echo esc_html($address->zip_code); ?></td>
                            <td><?php echo esc_html($address->country); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get all addresses
     */
    public static function get_addresses() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        return $wpdb->get_results("SELECT * FROM $table_name ORDER BY first_name ASC");
    }
    
    /**
     * Get single address by ID
     */
    public static function get_address($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    }
    
    /**
     * Add new address
     */
    public static function add_address($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'first_name' => sanitize_text_field($data['first_name']),
                'last_name' => sanitize_text_field($data['last_name']),
                'email' => sanitize_email($data['email']),
                'phone' => sanitize_text_field($data['phone']),
                'address' => sanitize_textarea_field($data['address']),
                'city' => sanitize_text_field($data['city']),
                'state' => sanitize_text_field($data['state']),
                'zip_code' => sanitize_text_field($data['zip_code']),
                'country' => sanitize_text_field($data['country'])
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $result ? $wpdb->insert_id : false;
    }
    
    /**
     * Update address
     */
    public static function update_address($id, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        $result = $wpdb->update(
            $table_name,
            array(
                'first_name' => sanitize_text_field($data['first_name']),
                'last_name' => sanitize_text_field($data['last_name']),
                'email' => sanitize_email($data['email']),
                'phone' => sanitize_text_field($data['phone']),
                'address' => sanitize_textarea_field($data['address']),
                'city' => sanitize_text_field($data['city']),
                'state' => sanitize_text_field($data['state']),
                'zip_code' => sanitize_text_field($data['zip_code']),
                'country' => sanitize_text_field($data['country'])
            ),
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }
    
    /**
     * Delete address
     */
    public static function delete_address($id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'address_book';
        
        return $wpdb->delete($table_name, array('id' => $id), array('%d'));
    }
} 