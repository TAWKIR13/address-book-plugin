# Address Book WordPress Plugin

A comprehensive WordPress plugin for managing addresses with admin panel functionality and frontend shortcode display.

## Features

### Admin Panel Features
- **Main Menu**: Address Book menu in WordPress admin
- **Submenu Items**:
  - All Addresses (list view)
  - Add New Address
- **CRUD Operations**:
  - Create new addresses
  - Read/List all addresses
  - Update existing addresses
  - Delete addresses (with AJAX confirmation)
- **Enhanced Admin Interface**:
  - Responsive table design
  - Search functionality
  - Sortable columns
  - Form validation
  - Success/error messages

### Frontend Features
- **Shortcode**: `[address_book]` to display addresses
- **Shortcode Parameters**:
  - `limit`: Number of addresses to display (default: 10)
  - `orderby`: Sort by field (first_name, last_name, email, city, created_at)
  - `order`: Sort order (ASC/DESC)
- **Interactive Features**:
  - Search functionality
  - Sortable columns
  - Export to CSV
  - Print functionality
  - Mobile responsive design

### Technical Features
- **AJAX Integration**: Smooth delete operations
- **jQuery Enhanced**: Interactive user experience
- **Responsive Design**: Works on all devices
- **Security**: Nonce verification and data sanitization
- **Database**: Custom table with proper indexing

## Installation

1. Upload the `address-book` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin will automatically create the required database table

## Usage

### Admin Panel
1. Go to **Address Book** in your WordPress admin menu
2. Use **Add New** to create addresses
3. Use **Edit** and **Delete** buttons in the address list
4. Search and sort addresses using the interactive features

### Frontend Display
Use the shortcode in any post or page:

```
[address_book]
```

With parameters:
```
[address_book limit="20" orderby="last_name" order="ASC"]
```

## Database Structure

The plugin creates a table `wp_address_book` with the following fields:
- `id` (Primary Key)
- `first_name`
- `last_name`
- `email`
- `phone`
- `address`
- `city`
- `state`
- `zip_code`
- `country`
- `created_at`
- `updated_at`

## File Structure

```
address-book/
├── address-book.php              # Main plugin file
├── includes/
│   ├── class-address-book.php    # Main plugin class
│   ├── class-address-book-admin.php  # Admin functionality
│   └── class-address-book-ajax.php   # AJAX handlers
├── assets/
│   ├── css/
│   │   ├── admin.css             # Admin styles
│   │   └── frontend.css          # Frontend styles
│   └── js/
│       ├── admin.js              # Admin JavaScript
│       └── frontend.js           # Frontend JavaScript
└── README.md                     # This file
```

## Shortcode Examples

### Basic Usage
```
[address_book]
```

### Advanced Usage
```
[address_book limit="50" orderby="city" order="DESC"]
```

### Display Recent Addresses
```
[address_book limit="5" orderby="created_at" order="DESC"]
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Security Features

- Nonce verification for all forms
- Data sanitization and validation
- SQL injection prevention
- XSS protection
- Capability checks for admin functions

## Customization

### Styling
You can customize the appearance by overriding the CSS classes:
- `.address-book-frontend` - Main container
- `.address-book-table` - Table styling
- `.address-book-search` - Search box

### JavaScript
The plugin uses jQuery and provides hooks for customization:
- `address_book_admin` - Admin JavaScript object
- `address_book_ajax` - Frontend JavaScript object

## Support

For support and feature requests, please contact the plugin developer.

## Changelog

### Version 1.0.0
- Initial release
- Complete CRUD functionality
- Admin panel with menu
- Frontend shortcode
- AJAX delete operations
- Responsive design
- Search and sort functionality
- Export and print features

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Developed with WordPress best practices and modern web standards. 