// AIMPact Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initializeComponents();
});

function initializeComponents() {
    initMobileMenu();
    initScrollEffects();
    initFAQAccordion();
    initDownloadLinks();
    initSmoothScrolling();
}

// Mobile Menu Toggle
function initMobileMenu() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            this.setAttribute('aria-expanded', !isExpanded);
            mainNav.classList.toggle('mobile-open');
            document.body.classList.toggle('mobile-menu-open');
            
            // Animate hamburger icon
            this.classList.toggle('active');
        });
        
        // Close mobile menu when clicking nav links
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mainNav.classList.remove('mobile-open');
                document.body.classList.remove('mobile-menu-open');
                mobileToggle.classList.remove('active');
            });
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mainNav.contains(e.target) && !mobileToggle.contains(e.target)) {
                if (mainNav.classList.contains('mobile-open')) {
                    mobileToggle.setAttribute('aria-expanded', 'false');
                    mainNav.classList.remove('mobile-open');
                    document.body.classList.remove('mobile-menu-open');
                    mobileToggle.classList.remove('active');
                }
            }
        });
    }
}

// Scroll Effects
function initScrollEffects() {
    const header = document.querySelector('.site-header');
    
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
    
    // Parallax effect for hero section (disabled to prevent excessive gap before section 2)
    const hero = document.querySelector('.hero');
    if (hero) {
        hero.style.transform = 'none';
    }
}

// FAQ Accordion
function initFAQAccordion() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        
        if (question && answer) {
            question.addEventListener('click', function() {
                const isActive = item.classList.contains('active');
                
                // Close all other FAQ items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
                
                // Update aria-expanded attribute
                question.setAttribute('aria-expanded', !isActive);
            });
        }
    });
}

// Download Links Handler
function initDownloadLinks() {
    const downloadLinks = document.querySelectorAll('.download-link');
    
    downloadLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const resource = this.getAttribute('data-resource');
            handleDownload(resource);
            
            // Track download event (for analytics)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'download', {
                    'event_category': 'Resource',
                    'event_label': resource,
                    'value': 1
                });
            }
        });
    });
}

// Handle Resource Downloads
function handleDownload(resource) {
    // Show download modal or redirect to lead capture
    switch(resource) {
        case 'ai-guide':
            showDownloadModal('AI Strategy Guide for SMBs', 'Get your complete guide to implementing AI strategically in growing businesses.');
            break;
        case 'ai-mistakes':
            showDownloadModal('5 AI Mistakes Costing SMBs $100K+', 'Avoid the costly mistakes that derail AI projects before they start.');
            break;
        default:
            // Redirect to contact form
            window.location.href = 'contact.php';
    }
}

// Show Download Modal (for lead capture)
function showDownloadModal(title, description) {
    // Create modal HTML
    const modalHTML = `
        <div class="download-modal-overlay" id="downloadModal">
            <div class="download-modal">
                <button class="modal-close" aria-label="Close modal">&times;</button>
                <div class="modal-content">
                    <h3>${title}</h3>
                    <p>${description}</p>
                    <form class="download-form" id="downloadForm">
                        <div class="form-group">
                            <label for="download_name">Full Name *</label>
                            <input type="text" id="download_name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="download_email">Email Address *</label>
                            <input type="email" id="download_email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="download_company">Company Name</label>
                            <input type="text" id="download_company" name="company">
                        </div>
                        <button type="submit" class="btn btn-primary">Download Now</button>
                        <p class="form-disclaimer">We'll email you the download link. No spam, ever.</p>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    const modal = document.getElementById('downloadModal');
    
    // Show modal
    requestAnimationFrame(() => {
        modal.classList.add('active');
    });
    
    // Close modal handlers
    const closeBtn = modal.querySelector('.modal-close');
    const overlay = modal.querySelector('.download-modal-overlay');
    
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            closeModal();
        }
    });
    
    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
    
    function closeModal() {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
    
    // Handle form submission
    const form = modal.querySelector('#downloadForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;
        
        // Simulate download process (replace with actual endpoint)
        setTimeout(() => {
            // Show success message
            modal.querySelector('.modal-content').innerHTML = `
                <div class="text-center">
                    <div style="font-size: 3rem; color: var(--success-green); margin-bottom: 1rem;">✓</div>
                    <h3>Download Sent!</h3>
                    <p>Check your email for the download link. It should arrive within a few minutes.</p>
                    <button class="btn btn-primary" onclick="closeModal()">Close</button>
                </div>
            `;
            
            // Track conversion
            if (typeof gtag !== 'undefined') {
                gtag('event', 'conversion', {
                    'event_category': 'Lead',
                    'event_label': 'Resource Download',
                    'value': 1
                });
            }
        }, 2000);
    });
}

// Smooth Scrolling for Anchor Links
function initSmoothScrolling() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const headerHeight = document.querySelector('.site-header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Form Utilities
function showFormError(form, message) {
    const errorDiv = form.querySelector('.form-error') || createErrorDiv();
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
    
    if (!form.querySelector('.form-error')) {
        form.insertBefore(errorDiv, form.firstChild);
    }
    
    // Scroll to error
    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showFormSuccess(form, message) {
    const successDiv = form.querySelector('.form-success') || createSuccessDiv();
    successDiv.textContent = message;
    successDiv.style.display = 'block';
    
    if (!form.querySelector('.form-success')) {
        form.insertBefore(successDiv, form.firstChild);
    }
    
    // Hide error if present
    const errorDiv = form.querySelector('.form-error');
    if (errorDiv) {
        errorDiv.style.display = 'none';
    }
    
    // Scroll to success
    successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function createErrorDiv() {
    const div = document.createElement('div');
    div.className = 'form-error';
    div.style.cssText = `
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        display: none;
    `;
    return div;
}

function createSuccessDiv() {
    const div = document.createElement('div');
    div.className = 'form-success';
    div.style.cssText = `
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        display: none;
    `;
    return div;
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Export functions for use in other scripts
window.AIMPact = {
    showFormError,
    showFormSuccess,
    debounce,
    throttle
};