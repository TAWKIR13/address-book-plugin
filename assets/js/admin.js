jQuery(document).ready(function($) {
    
    // Delete address functionality
    $('.delete-address').on('click', function(e) {
        e.preventDefault();
        
        var addressId = $(this).data('id');
        var row = $(this).closest('tr');
        
        if (confirm(address_book_admin.confirm_delete)) {
            $.ajax({
                url: address_book_admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'delete_address',
                    address_id: addressId,
                    nonce: address_book_admin.nonce
                },
                beforeSend: function() {
                    // Show loading state
                    row.css('opacity', '0.5');
                },
                success: function(response) {
                    if (response.success) {
                        // Remove the row with animation
                        row.fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if table is empty
                            var tbody = $('.address-book-list tbody');
                            if (tbody.find('tr').length === 0) {
                                tbody.html('<tr><td colspan="9">No addresses found.</td></tr>');
                            }
                        });
                        
                        // Show success message
                        showMessage(response.data, 'success');
                    } else {
                        // Show error message
                        showMessage(response.data, 'error');
                        row.css('opacity', '1');
                    }
                },
                error: function() {
                    // Show error message
                    showMessage('An error occurred while deleting the address.', 'error');
                    row.css('opacity', '1');
                }
            });
        }
    });
    
    // Form validation
    $('form').on('submit', function(e) {
        var requiredFields = $(this).find('[required]');
        var isValid = true;
        
        requiredFields.each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showMessage('Please fill in all required fields.', 'error');
        }
    });
    
    // Email validation
    $('input[type="email"]').on('blur', function() {
        var email = $(this).val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            $(this).addClass('error');
            showMessage('Please enter a valid email address.', 'error');
        } else {
            $(this).removeClass('error');
        }
    });
    
    // Phone validation
    $('input[type="tel"]').on('blur', function() {
        var phone = $(this).val();
        var phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        
        if (phone && !phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))) {
            $(this).addClass('error');
            showMessage('Please enter a valid phone number.', 'error');
        } else {
            $(this).removeClass('error');
        }
    });
    
    // Show message function
    function showMessage(message, type) {
        var messageClass = type === 'success' ? 'notice-success' : 'notice-error';
        var messageHtml = '<div class="notice ' + messageClass + ' is-dismissible"><p>' + message + '</p></div>';
        
        // Remove existing messages
        $('.notice').remove();
        
        // Add new message
        $('.wrap h1').after(messageHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('.notice').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    // Enhanced table functionality
    $('.address-book-list table').on('click', 'th', function() {
        var column = $(this).index();
        var table = $(this).closest('table');
        var tbody = table.find('tbody');
        var rows = tbody.find('tr').get();
        
        // Sort rows
        rows.sort(function(a, b) {
            var aText = $(a).find('td').eq(column).text();
            var bText = $(b).find('td').eq(column).text();
            return aText.localeCompare(bText);
        });
        
        // Re-append sorted rows
        $.each(rows, function(index, row) {
            tbody.append(row);
        });
    });
    
    // Search functionality
    var searchTimeout;
    $('<input type="text" placeholder="Search addresses..." style="margin: 10px 0; padding: 8px; width: 300px;">').insertBefore('.address-book-list table').on('keyup', function() {
        clearTimeout(searchTimeout);
        var searchTerm = $(this).val().toLowerCase();
        
        searchTimeout = setTimeout(function() {
            $('.address-book-list tbody tr').each(function() {
                var text = $(this).text().toLowerCase();
                if (text.indexOf(searchTerm) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }, 300);
    });
    
}); 