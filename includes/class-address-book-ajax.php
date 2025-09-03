<?php
/**
 * Address Book AJAX Class
 */
class Address_Book_Ajax {
    
    public function __construct() {
        // Constructor
    }
    
    public function init() {
        // Register AJAX actions
        add_action('wp_ajax_delete_address', array($this, 'delete_address'));
        add_action('wp_ajax_nopriv_delete_address', array($this, 'delete_address'));
    }
    
    /**
     * Delete address via AJAX
     */
    public function delete_address() {
        // Check nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'address_book_admin_nonce')) {
            wp_die(__('Security check failed.', 'address-book'));
        }
        
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'address-book'));
        }
        
        // Get address ID
        $address_id = intval($_POST['address_id']);
        
        if (!$address_id) {
            wp_send_json_error(__('Invalid address ID.', 'address-book'));
        }
        
        // Delete the address
        $result = Address_Book::delete_address($address_id);
        
        if ($result) {
            wp_send_json_success(__('Address deleted successfully.', 'address-book'));
        } else {
            wp_send_json_error(__('Failed to delete address.', 'address-book'));
        }
    }
} 