<?php
/**
 * Address Book Admin Class
 */
class Address_Book_Admin {
    
    public function __construct() {
        // Constructor
    }
    
    public function init() {
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Enqueue admin assets
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        
        // Handle form submissions
        add_action('admin_init', array($this, 'handle_form_submissions'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Address Book', 'address-book'),
            __('Address Book', 'address-book'),
            'manage_options',
            'address-book',
            array($this, 'address_list_page'),
            'dashicons-address',
            30
        );
        
        add_submenu_page(
            'address-book',
            __('All Addresses', 'address-book'),
            __('All Addresses', 'address-book'),
            'manage_options',
            'address-book',
            array($this, 'address_list_page')
        );
        
        add_submenu_page(
            'address-book',
            __('Add New Address', 'address-book'),
            __('Add New', 'address-book'),
            'manage_options',
            'address-book-add',
            array($this, 'add_address_page')
        );
        
        // Hidden page for editing
        add_submenu_page(
            null,
            __('Edit Address', 'address-book'),
            __('Edit Address', 'address-book'),
            'manage_options',
            'address-book-edit',
            array($this, 'edit_address_page')
        );
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'address-book') === false) {
            return;
        }
        
        wp_enqueue_style(
            'address-book-admin',
            ADDRESS_BOOK_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            ADDRESS_BOOK_VERSION
        );
        
        wp_enqueue_script(
            'address-book-admin',
            ADDRESS_BOOK_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            ADDRESS_BOOK_VERSION,
            true
        );
        
        wp_localize_script('address-book-admin', 'address_book_admin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('address_book_admin_nonce'),
            'confirm_delete' => __('Are you sure you want to delete this address?', 'address-book')
        ));
    }
    
    /**
     * Handle form submissions
     */
    public function handle_form_submissions() {
        if (isset($_POST['address_book_action'])) {
            $action = sanitize_text_field($_POST['address_book_action']);
            
            if ($action === 'add_address' && isset($_POST['address_book_nonce']) && wp_verify_nonce($_POST['address_book_nonce'], 'address_book_add')) {
                $this->process_add_address();
            } elseif ($action === 'edit_address' && isset($_POST['address_book_nonce']) && wp_verify_nonce($_POST['address_book_nonce'], 'address_book_edit')) {
                $this->process_edit_address();
            }
        }
    }
    
    /**
     * Process add address form
     */
    private function process_add_address() {
        $data = array(
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'address' => sanitize_textarea_field($_POST['address']),
            'city' => sanitize_text_field($_POST['city']),
            'state' => sanitize_text_field($_POST['state']),
            'zip_code' => sanitize_text_field($_POST['zip_code']),
            'country' => sanitize_text_field($_POST['country'])
        );
        
        $result = Address_Book::add_address($data);
        
        if ($result) {
            wp_redirect(admin_url('admin.php?page=address-book&message=added'));
            exit;
        } else {
            wp_redirect(admin_url('admin.php?page=address-book-add&error=1'));
            exit;
        }
    }
    
    /**
     * Process edit address form
     */
    private function process_edit_address() {
        $id = intval($_POST['address_id']);
        $data = array(
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'address' => sanitize_textarea_field($_POST['address']),
            'city' => sanitize_text_field($_POST['city']),
            'state' => sanitize_text_field($_POST['state']),
            'zip_code' => sanitize_text_field($_POST['zip_code']),
            'country' => sanitize_text_field($_POST['country'])
        );
        
        $result = Address_Book::update_address($id, $data);
        
        if ($result) {
            wp_redirect(admin_url('admin.php?page=address-book&message=updated'));
            exit;
        } else {
            wp_redirect(admin_url('admin.php?page=address-book-edit&id=' . $id . '&error=1'));
            exit;
        }
    }
    
    /**
     * Address list page
     */
    public function address_list_page() {
        $addresses = Address_Book::get_addresses();
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline"><?php _e('Address Book', 'address-book'); ?></h1>
            <a href="<?php echo admin_url('admin.php?page=address-book-add'); ?>" class="page-title-action"><?php _e('Add New', 'address-book'); ?></a>
            
            <?php $this->display_messages(); ?>
            
            <div class="address-book-list">
                <?php if (empty($addresses)): ?>
                    <p><?php _e('No addresses found.', 'address-book'); ?></p>
                <?php else: ?>
                    <table class="wp-list-table widefat fixed striped">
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
                                <th><?php _e('Actions', 'address-book'); ?></th>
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
                                    <td>
                                        <a href="<?php echo admin_url('admin.php?page=address-book-edit&id=' . $address->id); ?>" class="button button-small"><?php _e('Edit', 'address-book'); ?></a>
                                        <button class="button button-small button-link-delete delete-address" data-id="<?php echo $address->id; ?>"><?php _e('Delete', 'address-book'); ?></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * Add address page
     */
    public function add_address_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('Add New Address', 'address-book'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('address_book_add', 'address_book_nonce'); ?>
                <input type="hidden" name="address_book_action" value="add_address">
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="first_name"><?php _e('First Name', 'address-book'); ?></label></th>
                        <td><input type="text" id="first_name" name="first_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="last_name"><?php _e('Last Name', 'address-book'); ?></label></th>
                        <td><input type="text" id="last_name" name="last_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="email"><?php _e('Email', 'address-book'); ?></label></th>
                        <td><input type="email" id="email" name="email" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="phone"><?php _e('Phone', 'address-book'); ?></label></th>
                        <td><input type="tel" id="phone" name="phone" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="address"><?php _e('Address', 'address-book'); ?></label></th>
                        <td><textarea id="address" name="address" class="large-text" rows="3" required></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="city"><?php _e('City', 'address-book'); ?></label></th>
                        <td><input type="text" id="city" name="city" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="state"><?php _e('State/Province', 'address-book'); ?></label></th>
                        <td><input type="text" id="state" name="state" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="zip_code"><?php _e('ZIP/Postal Code', 'address-book'); ?></label></th>
                        <td><input type="text" id="zip_code" name="zip_code" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="country"><?php _e('Country', 'address-book'); ?></label></th>
                        <td><input type="text" id="country" name="country" class="regular-text" required></td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="submit" id="submit" class="button button-primary" value="<?php _e('Add Address', 'address-book'); ?>">
                    <a href="<?php echo admin_url('admin.php?page=address-book'); ?>" class="button"><?php _e('Cancel', 'address-book'); ?></a>
                </p>
            </form>
        </div>
        <?php
    }
    
    /**
     * Edit address page
     */
    public function edit_address_page() {
        $address_id = intval($_GET['id']);
        
        if (!$address_id) {
            wp_die(__('Invalid address ID.', 'address-book'));
        }
        
        $address = Address_Book::get_address($address_id);
        
        if (!$address) {
            wp_die(__('Address not found.', 'address-book'));
        }
        
        ?>
        <div class="wrap">
            <h1><?php _e('Edit Address', 'address-book'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('address_book_edit', 'address_book_nonce'); ?>
                <input type="hidden" name="address_book_action" value="edit_address">
                <input type="hidden" name="address_id" value="<?php echo $address_id; ?>">
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="first_name"><?php _e('First Name', 'address-book'); ?></label></th>
                        <td><input type="text" id="first_name" name="first_name" class="regular-text" value="<?php echo esc_attr($address->first_name); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="last_name"><?php _e('Last Name', 'address-book'); ?></label></th>
                        <td><input type="text" id="last_name" name="last_name" class="regular-text" value="<?php echo esc_attr($address->last_name); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="email"><?php _e('Email', 'address-book'); ?></label></th>
                        <td><input type="email" id="email" name="email" class="regular-text" value="<?php echo esc_attr($address->email); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="phone"><?php _e('Phone', 'address-book'); ?></label></th>
                        <td><input type="tel" id="phone" name="phone" class="regular-text" value="<?php echo esc_attr($address->phone); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="address"><?php _e('Address', 'address-book'); ?></label></th>
                        <td><textarea id="address" name="address" class="large-text" rows="3" required><?php echo esc_textarea($address->address); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="city"><?php _e('City', 'address-book'); ?></label></th>
                        <td><input type="text" id="city" name="city" class="regular-text" value="<?php echo esc_attr($address->city); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="state"><?php _e('State/Province', 'address-book'); ?></label></th>
                        <td><input type="text" id="state" name="state" class="regular-text" value="<?php echo esc_attr($address->state); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="zip_code"><?php _e('ZIP/Postal Code', 'address-book'); ?></label></th>
                        <td><input type="text" id="zip_code" name="zip_code" class="regular-text" value="<?php echo esc_attr($address->zip_code); ?>" required></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="country"><?php _e('Country', 'address-book'); ?></label></th>
                        <td><input type="text" id="country" name="country" class="regular-text" value="<?php echo esc_attr($address->country); ?>" required></td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="submit" id="submit" class="button button-primary" value="<?php _e('Update Address', 'address-book'); ?>">
                    <a href="<?php echo admin_url('admin.php?page=address-book'); ?>" class="button"><?php _e('Cancel', 'address-book'); ?></a>
                </p>
            </form>
        </div>
        <?php
    }
    
    /**
     * Display admin messages
     */
    private function display_messages() {
        if (isset($_GET['message'])) {
            $message = sanitize_text_field($_GET['message']);
            $class = 'notice notice-success';
            $text = '';
            
            switch ($message) {
                case 'added':
                    $text = __('Address added successfully.', 'address-book');
                    break;
                case 'updated':
                    $text = __('Address updated successfully.', 'address-book');
                    break;
                case 'deleted':
                    $text = __('Address deleted successfully.', 'address-book');
                    break;
            }
            
            if ($text) {
                echo '<div class="' . $class . ' is-dismissible"><p>' . $text . '</p></div>';
            }
        }
        
        if (isset($_GET['error'])) {
            echo '<div class="notice notice-error is-dismissible"><p>' . __('An error occurred. Please try again.', 'address-book') . '</p></div>';
        }
    }
} 