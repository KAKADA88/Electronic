/**
 * Admin Settings Page - Tab Switching
 */
(function() {
    'use strict';
    
    window.switchTab = function(tabName) {
        // Hide all sections
        var sections = document.querySelectorAll('.settings-section');
        sections.forEach(function(section) {
            section.classList.remove('active');
        });
        
        // Remove active class from all buttons
        var buttons = document.querySelectorAll('.tab-btn');
        buttons.forEach(function(btn) {
            btn.classList.remove('active');
        });
        
        // Show selected section
        document.getElementById(tabName).classList.add('active');
        
        // Add active class to clicked button
        event.target.classList.add('active');
    };
})();
