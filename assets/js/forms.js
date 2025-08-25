// AIMPact Form Handling

document.addEventListener('DOMContentLoaded', function() {
    initForms();
});

function initForms() {
    initAssessmentForm();
    initContactForm();
    initFormValidation();
}

// Assessment Form Handler
function initAssessmentForm() {
    const assessmentForm = document.getElementById('assessment-form');
    
    if (assessmentForm) {
        assessmentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateAssessmentForm(this)) {
                submitForm(this, 'assessment');
            }
        });
        
        // Auto-save form data to localStorage
        const formInputs = assessmentForm.querySelectorAll('input, select, textarea');
        formInputs.forEach(input => {
            // Load saved data
            const savedValue = localStorage.getItem(`assessment_${input.name}`);
            if (savedValue && input.type !== 'submit') {
                input.value = savedValue;
            }
            
            // Save on change
            input.addEventListener('change', function() {
                localStorage.setItem(`assessment_${this.name}`, this.value);
            });
        });
    }
}

// Contact Form Handler
function initContactForm() {
    const contactForm = document.getElementById('contact-form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateContactForm(this)) {
                submitForm(this, 'contact');
            }
        });
    }
}

// Generic Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Clear validation on focus
            input.addEventListener('focus', function() {
                clearFieldValidation(this);
            });
        });
    });
}

// Form Submission Handler
async function submitForm(form, type) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    const formData = new FormData(form);
    
    // Show loading state
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;
    form.classList.add('submitting');
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });
        
        if (response.ok) {
            // Clear localStorage for assessment form
            if (type === 'assessment') {
                clearAssessmentStorage();
            }
            
            // Track successful submission
            trackFormSubmission(type);
            
            // Redirect to thank you page or show success message
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                const result = await response.text();
                AIMPact.showFormSuccess(form, 'Thank you! We\'ll be in touch soon.');
                
                // Reset form after success
                setTimeout(() => {
                    form.reset();
                }, 2000);
            }
        } else {
            throw new Error('Submission failed');
        }
        
    } catch (error) {
        console.error('Form submission error:', error);
        AIMPact.showFormError(form, 'Sorry, there was a problem submitting your form. Please try again or contact us directly.');
    } finally {
        // Reset button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        form.classList.remove('submitting');
    }
}

// Assessment Form Validation
function validateAssessmentForm(form) {
    let isValid = true;
    const errors = [];
    
    // Required fields
    const requiredFields = [
        { name: 'company_name', label: 'Company Name' },
        { name: 'industry', label: 'Industry' },
        { name: 'company_size', label: 'Company Size' },
        { name: 'first_name', label: 'First Name' },
        { name: 'last_name', label: 'Last Name' },
        { name: 'email', label: 'Email Address' },
        { name: 'job_title', label: 'Job Title' }
    ];
    
    requiredFields.forEach(field => {
        const input = form.querySelector(`[name="${field.name}"]`);
        if (!input || !input.value.trim()) {
            errors.push(`${field.label} is required.`);
            markFieldAsInvalid(input);
            isValid = false;
        } else {
            markFieldAsValid(input);
        }
    });
    
    // Email validation
    const emailInput = form.querySelector('[name="email"]');
    if (emailInput && emailInput.value) {
        if (!isValidEmail(emailInput.value)) {
            errors.push('Please enter a valid email address.');
            markFieldAsInvalid(emailInput);
            isValid = false;
        }
    }
    
    // Phone validation (if provided)
    const phoneInput = form.querySelector('[name="phone"]');
    if (phoneInput && phoneInput.value) {
        if (!isValidPhone(phoneInput.value)) {
            errors.push('Please enter a valid phone number.');
            markFieldAsInvalid(phoneInput);
            isValid = false;
        }
    }
    
    if (!isValid) {
        AIMPact.showFormError(form, errors.join(' '));
        
        // Focus on first invalid field
        const firstInvalid = form.querySelector('.field-invalid');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    }
    
    return isValid;
}

// Contact Form Validation
function validateContactForm(form) {
    let isValid = true;
    const errors = [];
    
    // Required fields for contact form
    const requiredFields = [
        { name: 'name', label: 'Name' },
        { name: 'email', label: 'Email' },
        { name: 'message', label: 'Message' }
    ];
    
    requiredFields.forEach(field => {
        const input = form.querySelector(`[name="${field.name}"]`);
        if (!input || !input.value.trim()) {
            errors.push(`${field.label} is required.`);
            markFieldAsInvalid(input);
            isValid = false;
        } else {
            markFieldAsValid(input);
        }
    });
    
    // Email validation
    const emailInput = form.querySelector('[name="email"]');
    if (emailInput && emailInput.value) {
        if (!isValidEmail(emailInput.value)) {
            errors.push('Please enter a valid email address.');
            markFieldAsInvalid(emailInput);
            isValid = false;
        }
    }
    
    if (!isValid) {
        AIMPact.showFormError(form, errors.join(' '));
        
        // Focus on first invalid field
        const firstInvalid = form.querySelector('.field-invalid');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    }
    
    return isValid;
}

// Individual Field Validation
function validateField(input) {
    const fieldType = input.type;
    const fieldName = input.name;
    const value = input.value.trim();
    
    // Clear previous validation
    clearFieldValidation(input);
    
    // Required field check
    if (input.hasAttribute('required') && !value) {
        showFieldError(input, 'This field is required.');
        return false;
    }
    
    // Email validation
    if (fieldType === 'email' && value) {
        if (!isValidEmail(value)) {
            showFieldError(input, 'Please enter a valid email address.');
            return false;
        }
    }
    
    // Phone validation
    if (fieldName === 'phone' && value) {
        if (!isValidPhone(value)) {
            showFieldError(input, 'Please enter a valid phone number.');
            return false;
        }
    }
    
    markFieldAsValid(input);
    return true;
}

// Validation Utilities
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    const cleanPhone = phone.replace(/[\s\-\(\)]/g, '');
    return phoneRegex.test(cleanPhone) && cleanPhone.length >= 10;
}

// Field Validation UI
function markFieldAsValid(input) {
    input.classList.remove('field-invalid');
    input.classList.add('field-valid');
    
    const errorMsg = input.parentNode.querySelector('.field-error');
    if (errorMsg) {
        errorMsg.remove();
    }
}

function markFieldAsInvalid(input) {
    input.classList.remove('field-valid');
    input.classList.add('field-invalid');
}

function showFieldError(input, message) {
    markFieldAsInvalid(input);
    
    // Remove existing error message
    const existingError = input.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Create new error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.cssText = `
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: block;
    `;
    
    input.parentNode.appendChild(errorDiv);
}

function clearFieldValidation(input) {
    input.classList.remove('field-valid', 'field-invalid');
    
    const errorMsg = input.parentNode.querySelector('.field-error');
    if (errorMsg) {
        errorMsg.remove();
    }
}

// localStorage Management
function clearAssessmentStorage() {
    const keys = Object.keys(localStorage);
    keys.forEach(key => {
        if (key.startsWith('assessment_')) {
            localStorage.removeItem(key);
        }
    });
}

// Analytics Tracking
function trackFormSubmission(formType) {
    // Google Analytics tracking
    if (typeof gtag !== 'undefined') {
        gtag('event', 'form_submit', {
            'event_category': 'Form',
            'event_label': formType,
            'value': 1
        });
        
        // Track as conversion for assessment form
        if (formType === 'assessment') {
            gtag('event', 'conversion', {
                'send_to': 'AW-CONVERSION_ID', // Replace with actual conversion ID
                'event_callback': function() {
                    console.log('Conversion tracked');
                }
            });
        }
    }
    
    // Facebook Pixel tracking
    if (typeof fbq !== 'undefined') {
        fbq('track', 'Lead', {
            content_name: formType === 'assessment' ? 'AI Readiness Assessment' : 'Contact Form',
            content_category: 'Lead Generation'
        });
    }
}