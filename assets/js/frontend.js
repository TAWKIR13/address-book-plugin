jQuery(document).ready(function($) {
    
    // Add data attributes for mobile responsive table
    $('.address-book-table th').each(function(index) {
        $('.address-book-table td:nth-child(' + (index + 1) + ')').attr('data-label', $(this).text());
    });
    
    // Add sorting functionality to frontend table
    $('.address-book-table th').on('click', function() {
        var column = $(this).index();
        var table = $(this).closest('table');
        var tbody = table.find('tbody');
        var rows = tbody.find('tr').get();
        var isAscending = $(this).hasClass('sort-asc');
        
        // Remove existing sort classes
        table.find('th').removeClass('sort-asc sort-desc');
        
        // Add sort class
        $(this).addClass(isAscending ? 'sort-desc' : 'sort-asc');
        
        // Sort rows
        rows.sort(function(a, b) {
            var aText = $(a).find('td').eq(column).text().trim();
            var bText = $(b).find('td').eq(column).text().trim();
            
            // Try to parse as numbers if possible
            var aNum = parseFloat(aText);
            var bNum = parseFloat(bText);
            
            if (!isNaN(aNum) && !isNaN(bNum)) {
                return isAscending ? bNum - aNum : aNum - bNum;
            } else {
                return isAscending ? bText.localeCompare(aText) : aText.localeCompare(bText);
            }
        });
        
        // Re-append sorted rows with animation
        tbody.find('tr').fadeOut(200, function() {
            tbody.empty();
            $.each(rows, function(index, row) {
                $(row).hide().appendTo(tbody).fadeIn(200);
            });
        });
    });
    
    // Add hover effect for better UX
    $('.address-book-table th').css('cursor', 'pointer');
    $('.address-book-table th').hover(
        function() {
            $(this).css('background-color', '#e9ecef');
        },
        function() {
            $(this).css('background-color', '#f8f9fa');
        }
    );
    
    // Add search functionality to frontend table
    if ($('.address-book-table').length) {
        var searchBox = $('<div class="address-book-search" style="margin-bottom: 15px;"><input type="text" placeholder="Search addresses..." style="width: 100%; max-width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></div>');
        $('.address-book-frontend').prepend(searchBox);
        
        var searchTimeout;
        searchBox.find('input').on('keyup', function() {
            clearTimeout(searchTimeout);
            var searchTerm = $(this).val().toLowerCase();
            
            searchTimeout = setTimeout(function() {
                $('.address-book-table tbody tr').each(function() {
                    var text = $(this).text().toLowerCase();
                    if (text.indexOf(searchTerm) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
                
                // Show "no results" message if needed
                var visibleRows = $('.address-book-table tbody tr:visible').length;
                var noResultsRow = $('.address-book-table tbody .no-results');
                
                if (visibleRows === 0 && searchTerm) {
                    if (noResultsRow.length === 0) {
                        $('.address-book-table tbody').append('<tr class="no-results"><td colspan="8" style="text-align: center; padding: 20px; color: #666;">No addresses found matching your search.</td></tr>');
                    }
                } else {
                    noResultsRow.remove();
                }
            }, 300);
        });
    }
    
    // Add export functionality
    if ($('.address-book-table').length) {
        var exportButton = $('<button class="address-book-export" style="margin-bottom: 15px; margin-left: 10px; padding: 8px 16px; background: #0073aa; color: white; border: none; border-radius: 4px; cursor: pointer;">Export to CSV</button>');
        $('.address-book-search').append(exportButton);
        
        exportButton.on('click', function() {
            var csv = [];
            var rows = $('.address-book-table tr');
            
            rows.each(function() {
                var row = [];
                var cols = $(this).find('td, th');
                cols.each(function() {
                    var text = $(this).text().trim();
                    // Escape quotes and wrap in quotes if contains comma
                    if (text.indexOf(',') > -1 || text.indexOf('"') > -1) {
                        text = '"' + text.replace(/"/g, '""') + '"';
                    }
                    row.push(text);
                });
                csv.push(row.join(','));
            });
            
            var csvContent = csv.join('\n');
            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            
            if (link.download !== undefined) {
                var url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'address_book.csv');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }
    
    // Add print functionality
    if ($('.address-book-table').length) {
        var printButton = $('<button class="address-book-print" style="margin-bottom: 15px; margin-left: 10px; padding: 8px 16px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Print</button>');
        $('.address-book-search').append(printButton);
        
        printButton.on('click', function() {
            window.print();
        });
    }
    
    // Add responsive table enhancements
    function enhanceMobileTable() {
        if ($(window).width() <= 768) {
            $('.address-book-table').addClass('mobile-responsive');
        } else {
            $('.address-book-table').removeClass('mobile-responsive');
        }
    }
    
    // Run on load and resize
    enhanceMobileTable();
    $(window).on('resize', enhanceMobileTable);
    
}); 