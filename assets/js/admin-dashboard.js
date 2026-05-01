/**
 * Admin Dashboard - Animations & Interactions
 */
(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stat cards on load
        var statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(function(card, index) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(function() {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
        });
        
        // Animate admin cards
        var adminCards = document.querySelectorAll('.admin-card');
        adminCards.forEach(function(card, index) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(function() {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 200 + (100 * index));
        });
        
        // Add hover effect to action buttons
        var actionButtons = document.querySelectorAll('.action-btn');
        actionButtons.forEach(function(btn) {
            btn.addEventListener('mouseenter', function() {
                btn.style.transform = 'translateY(-5px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                btn.style.transform = 'translateY(0)';
            });
        });
        
        // Refresh dashboard data every 5 minutes (optional)
        setInterval(function() {
            // You can add AJAX call here to refresh data
            console.log('Dashboard data refreshed');
        }, 300000);
    });
})();
