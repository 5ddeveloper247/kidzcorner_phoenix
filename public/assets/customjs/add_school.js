// add_school.js

$(document).ready(function() {
    // Initialize School Management if on add school page
    if ($('#schoolForm').length > 0) {
        initializeAddSchoolForm();
    }
});

// Add custom validation method for special characters
    $.validator.addMethod("specialChar", function(value, element) {
        return this.optional(element) || /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value);
    }, "Password must contain at least one special character (!@#$%^&*()_+-=[]{}|;':\",./<>?)");

function initializeAddSchoolForm() {
    $.validator.addMethod("filesize", function(value, element, param) {
        return this.optional(element) || (element.files[0] && element.files[0].size <= param);
    }, "File size must be less than {0} bytes");

    // Initialize jQuery Validation for Add School Form
    $("#schoolForm").validate({
        ignore: ':hidden:not(#logo)',
        rules: {
            name: { required: true, minlength: 2, maxlength: 255 },
            email: { required: true, email: true, maxlength: 255 },
            password: { required: true, minlength: 8, maxlength: 255, specialChar: true },
            password_confirmation: { required: true, equalTo: "#password" },
            phone: { required: true, minlength: 10, maxlength: 20, digits: true },
            country: { required: true },
            logo: { 
                required: false, 
                extension: "jpg|jpeg|png|gif|webp",
                filesize: 2097152 // 2MB in bytes
            }
        },
        messages: {
            name: { 
                required: "Please enter the school name", 
                minlength: "Name must be at least 2 characters long", 
                maxlength: "Name cannot exceed 255 characters" 
            },
            email: { 
                required: "Please enter an email address", 
                email: "Please enter a valid email address", 
                maxlength: "Email cannot exceed 255 characters" 
            },
            password: { 
                required: "Please enter a password", 
                minlength: "Password must be at least 8 characters long", 
                maxlength: "Password cannot exceed 255 characters",
                specialChar: "Password must contain at least one special character (!@#$%^&*()_+-=[]{}|;':\",./<>?)"
            },
            password_confirmation: { 
                required: "Please confirm your password", 
                equalTo: "Passwords do not match" 
            },
            phone: { 
                required: "Please enter a phone number", 
                minlength: "Phone number must be at least 10 digits", 
                maxlength: "Phone number cannot exceed 20 digits", 
                digits: "Please enter only numbers" 
            },
            country: { required: "Please select a country" },
            logo: {
                extension: "Please select a valid image file (JPG, JPEG, PNG, GIF, WEBP)",
                filesize: "Logo file size must be less than 2MB"
            }
        },
        errorElement: "div",
        errorClass: "error",
        errorPlacement: function(error, element) {
            if (element.closest('.password-field').length) {
                error.insertAfter(element.closest('.password-field'));
            } else if (element.attr('name') === 'logo') {
                $('#logoError').empty().append(error).show();
                $('.logo-upload-container').addClass('has-error');
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(element) { 
            $(element).addClass("error");
            $(element).addClass("is-invalid");
        },
        unhighlight: function(element) { 
            $(element).removeClass("error");
            $(element).removeClass("is-invalid");
        },
        submitHandler: function(form, event) {
            event.preventDefault(); 
            submitSchoolForm();
            return false; 
        }
    });

    // Reset form validation when reset button is clicked
    $('button[type="reset"]').click(function(e) {
        e.preventDefault();
        resetSchoolForm();
    });

    bindLogoPicker();
}

function showLogoError(message) {
    const box = document.getElementById('logoError');
    if (box) {
        box.textContent = message;
        box.style.display = 'block';
    }
    $('.logo-upload-container').addClass('has-error');
    if (typeof toastr !== 'undefined') {
        toastr.error(message, 'Logo');
    }
}

function clearLogoError() {
    const box = document.getElementById('logoError');
    if (box) {
        box.textContent = '';
        box.style.display = 'none';
    }
    $('.logo-upload-container').removeClass('has-error');
    $('#logo').removeClass('error is-invalid');
}

// Submit school form using AJAX function
function submitSchoolForm() {
    const form = $('#schoolForm');
    const formData = new FormData(form[0]);
    const logoInput = document.getElementById('logo');
    if (logoInput && logoInput.files && logoInput.files[0]) {
        formData.set('logo', logoInput.files[0]);
    }
    const url = form.attr('action');
    
    // Clear previous validation errors
    clearValidationErrors();
    
    // Disable submit button to prevent double submission
    const submitBtn = $('#submitBtn');
    const originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Adding...');
    
    SendAjaxRequestToServer('POST', url, formData, 'json', addSchoolResponse, '', '');
}

// Callback function for add school response
function addSchoolResponse(response) {
    const submitBtn = $('#submitBtn');
    const originalText = '<i class="bx bx-plus"></i> Add School';
    
    // Re-enable submit button
    submitBtn.prop('disabled', false).html(originalText);
    
    if (response.success || response.status == 200 || response.status == '200') {
        toastr.success(response.message || 'School added successfully!', 'Success', {
            timeOut: 3000
        });
        
        // Check if we should redirect
        if (response.redirect) {
            setTimeout(function() {
                window.location.href = response.redirect;
            }, 1500);
        } else {
            // Reset form if staying on same page
            resetSchoolForm();
        }
    } else {
        // Handle validation errors
        if (response.errors) {
            displayValidationErrors(response.errors);
        }
        
        toastr.error(response.message || 'An error occurred while adding the school.', 'Error', {
            timeOut: 5000
        });
    }
}

// Display validation errors
function displayValidationErrors(errors) {
    $.each(errors, function(field, messages) {
        const fieldElement = $('[name="' + field + '"]');
        if (fieldElement.length) {
            fieldElement.addClass('error is-invalid');
            
            // Remove existing error message for this field
            if (field === 'logo') {
                clearLogoError();
                showLogoError(messages[0]);
            } else {
                fieldElement.siblings('.error').remove();
                
                // Add new error message
                const errorDiv = $('<div class="error">' + messages[0] + '</div>');
                if (fieldElement.closest('.password-field').length) {
                    errorDiv.insertAfter(fieldElement.closest('.password-field'));
                } else {
                    errorDiv.insertAfter(fieldElement);
                }
            }
        }
    });
}

// Reset school form
function resetSchoolForm() {
    const form = $('#schoolForm');
    form[0].reset();
    if (form.data('validator')) {
        form.validate().resetForm();
    }
    clearValidationErrors();
    $('#alertContainer').empty();
    
    // Reset logo preview
    removeLogo();
}

// Clear validation errors
function clearValidationErrors() {
    $('.form-control, .form-select').removeClass('error is-invalid');
    $('.error').remove();
    clearLogoError();
}

function bindLogoPicker() {
    const picker = document.getElementById('logoPicker');
    const fileInput = document.getElementById('logo');
    const removeBtn = document.getElementById('logoRemove');

    if (picker && fileInput) {
        picker.addEventListener('click', function() {
            fileInput.click();
        });
        picker.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });
        fileInput.addEventListener('change', function() {
            previewLogo(this);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            removeLogo(e);
        });
    }
}

function resetLogoPreview() {
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');
    const removeBtn = document.getElementById('logoRemove');
    const container = document.querySelector('.logo-upload-container');
    const fileInput = document.getElementById('logo');

    if (preview) {
        preview.src = '';
        preview.classList.remove('show');
        preview.style.display = 'none';
    }
    if (placeholder) {
        placeholder.classList.remove('hide');
        placeholder.style.display = '';
    }
    if (removeBtn) {
        removeBtn.classList.remove('show');
        removeBtn.style.display = 'none';
    }
    if (container) {
        container.classList.remove('has-image');
    }
    if (fileInput) {
        fileInput.value = '';
    }
}

function removeLogo(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    resetLogoPreview();
    clearLogoError();
}

// Preview logo function (global scope for onchange)
function getLogoExtension(file) {
    const name = (file.name || '').toLowerCase();
    const match = name.match(/\.([a-z0-9]+)$/);
    return match ? match[1] : '';
}

function isAllowedLogoFile(file) {
    const ext = getLogoExtension(file);
    return ['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) !== -1;
}

function rejectLogo(message) {
    resetLogoPreview();
    showLogoError(message);
}

function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');
    const removeBtn = document.getElementById('logoRemove');
    const container = document.querySelector('.logo-upload-container');

    if (!input.files || !input.files[0]) {
        return;
    }

    const file = input.files[0];
    const ext = getLogoExtension(file);
    const sizeMb = (file.size / 1048576).toFixed(2);

    if (!isAllowedLogoFile(file)) {
        const shownExt = ext ? ext.toUpperCase() : 'unknown';
        rejectLogo('This file type (.' + shownExt + ') is not allowed. Please upload JPG, JPEG, PNG, GIF or WEBP.');
        return;
    }

    if (file.size > 2097152) {
        rejectLogo('This image is too large (' + sizeMb + ' MB). Maximum allowed size is 2 MB.');
        return;
    }

    if (!file.size) {
        rejectLogo('This file is empty. Please choose another image.');
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        if (preview) {
            preview.src = e.target.result;
            preview.classList.add('show');
            preview.style.display = 'block';
        }
        if (placeholder) {
            placeholder.classList.add('hide');
            placeholder.style.display = 'none';
        }
        if (removeBtn) {
            removeBtn.classList.add('show');
            removeBtn.style.display = 'flex';
        }
        if (container) {
            container.classList.remove('has-error');
            container.classList.add('has-image');
        }
        clearLogoError();
    };
    reader.onerror = function() {
        rejectLogo('Could not read the selected image. Please try another file.');
    };
    reader.readAsDataURL(file);
}

// Password visibility toggle function
function togglePassword(fieldId, iconElement) {
    const passwordField = document.getElementById(fieldId);
    const icon = iconElement.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
    }
}