/**
 * Admin Categories Page - Modal & Interactions
 */
(function() {
    'use strict';
    
    window.editCategory = function(id, name, description) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;
        document.getElementById('editModal').style.display = 'flex';
    };
    
    window.closeModal = function() {
        document.getElementById('editModal').style.display = 'none';
    };
    
    // Close modal on outside click
    document.addEventListener('click', function(e) {
        var modal = document.getElementById('editModal');
        if (e.target === modal) {
            closeModal();
        }
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
})();
