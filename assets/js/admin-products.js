/**
 * Admin Products Page - Search, Filter & Enhanced Interactions
 */
(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        var searchInput = document.getElementById('productSearch');
        var stockFilter = document.getElementById('stockFilter');
        var tableRows = document.querySelectorAll('.product-row');
        var statCards = document.querySelectorAll('.product-stat-card');
        
        // Search and Filter Functionality
        if (searchInput && stockFilter && tableRows.length) {
            function filterProducts() {
                var searchTerm = searchInput.value.toLowerCase().trim();
                var stockValue = stockFilter.value;
                var visibleCount = 0;
                
                tableRows.forEach(function(row) {
                    var productName = row.dataset.name;
                    var stockStatus = row.dataset.stock;
                    
                    var matchesSearch = !searchTerm || productName.includes(searchTerm);
                    var matchesStock = stockValue === 'all' || 
                                       (stockValue === 'in-stock' && stockStatus === 'stock-in') ||
                                       (stockValue === 'low-stock' && stockStatus === 'stock-low') ||
                                       (stockValue === 'out-of-stock' && stockStatus === 'stock-out');
                    
                    if (matchesSearch && matchesStock) {
                        row.style.display = '';
                        visibleCount++;
                        
                        // Add fade-in animation
                        row.style.opacity = '0';
                        row.style.transform = 'translateY(10px)';
                        setTimeout(function() {
                            row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                            row.style.opacity = '1';
                            row.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Update search results count (optional)
                updateSearchResultsCount(visibleCount, searchTerm);
            }
            
            function updateSearchResultsCount(count, term) {
                // Remove existing count display if any
                var existingCount = document.querySelector('.search-results-count');
                if (existingCount) {
                    existingCount.remove();
                }
                
                // Show count when searching
                if (term && count !== tableRows.length) {
                    var countDiv = document.createElement('div');
                    countDiv.className = 'search-results-count';
                    countDiv.style.cssText = 'margin-top: 10px; font-size: 0.9rem; color: var(--gray-600); font-weight: 500;';
                    countDiv.textContent = 'Showing ' + count + ' of ' + tableRows.length + ' products';
                    
                    var headerActions = document.querySelector('.products-header-actions');
                    if (headerActions) {
                        headerActions.appendChild(countDiv);
                    }
                }
            }
            
            searchInput.addEventListener('input', filterProducts);
            stockFilter.addEventListener('change', filterProducts);
            
            // Add keyboard shortcut (Ctrl/Cmd + K to focus search)
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.select();
                }
            });
        }
        
        // Animate stat cards on load
        if (statCards.length) {
            statCards.forEach(function(card, index) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(function() {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        }
        
        // Add confirmation dialog for delete buttons
        var deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                var productName = btn.closest('tr').querySelector('.product-details h3');
                var name = productName ? productName.textContent : 'this product';
                
                if (!confirm('Are you sure you want to delete "' + name + '"?\n\nThis action cannot be undone!')) {
                    e.preventDefault();
                }
            });
        });
        
        // Add table row click to highlight
        tableRows.forEach(function(row) {
            row.addEventListener('click', function(e) {
                // Don't highlight if clicking buttons
                if (e.target.closest('.btn-action')) {
                    return;
                }
                
                // Remove highlight from all rows
                tableRows.forEach(function(r) {
                    r.style.backgroundColor = '';
                });
                
                // Highlight current row briefly
                row.style.backgroundColor = 'rgba(99, 102, 241, 0.05)';
                setTimeout(function() {
                    row.style.backgroundColor = '';
                }, 300);
            });
        });
        
        // Add loading state to buttons on click
        var actionButtons = document.querySelectorAll('.btn-action');
        actionButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (btn.classList.contains('btn-delete')) {
                    btn.style.pointerEvents = 'none';
                    btn.style.opacity = '0.6';
                    
                    setTimeout(function() {
                        btn.style.pointerEvents = '';
                        btn.style.opacity = '';
                    }, 1000);
                }
            });
        });
    });
})();
