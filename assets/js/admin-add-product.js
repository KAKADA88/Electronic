/**
 * Admin Add Product Page - Image Preview & Form Handling
 */
(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        var imageInput = document.getElementById('image');
        var imagePreview = document.getElementById('imagePreview');
        var previewImg = document.getElementById('previewImg');
        var productForm = document.querySelector('form');
        var submitBtn = document.querySelector('.btn-form-primary');
        
        // Image Preview Functionality
        if (imageInput && imagePreview && previewImg) {
            imageInput.addEventListener('change', function(e) {
                var file = e.target.files[0];
                
                if (file) {
                    // Validate file size (5MB max)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Image size must be less than 5MB');
                        imageInput.value = '';
                        return;
                    }
                    
                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        alert('Please upload a valid image file');
                        imageInput.value = '';
                        return;
                    }
                    
                    var reader = new FileReader();
                    
                    reader.onload = function(event) {
                        previewImg.src = event.target.result;
                        imagePreview.classList.add('active');
                    };
                    
                    reader.onerror = function() {
                        alert('Error reading image file');
                        imageInput.value = '';
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Form Submission with Loading State
        if (productForm && submitBtn) {
            productForm.addEventListener('submit', function(e) {
                // Add loading state
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                
                // Optional: You can add form validation here
                var requiredFields = productForm.querySelectorAll('[required]');
                var isValid = true;
                
                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = 'var(--danger)';
                        
                        // Reset border after 2 seconds
                        setTimeout(function() {
                            field.style.borderColor = '';
                        }, 2000);
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                    
                    // Scroll to first invalid field
                    var firstInvalid = productForm.querySelector('[style*="border-color: var(--danger)"]');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalid.focus();
                    }
                }
            });
            
            // Reset border color on input
            var inputs = productForm.querySelectorAll('input, textarea, select');
            inputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    this.style.borderColor = '';
                });
            });
        }
    });
})();
