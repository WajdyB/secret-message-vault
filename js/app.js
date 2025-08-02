/**
 * Secret Message Vault - JavaScript Enhancements
 * Provides enhanced UX with animations and interactive features
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initAnimations();
    initFormValidation();
    initCopyToClipboard();
    initPasswordToggles();
    initCharacterCounters();
    initLoadingStates();
});

/**
 * Initialize smooth animations and transitions
 */
function initAnimations() {
    // Add fade-in animation to main content
    const mainContent = document.querySelector('.main-content');
    if (mainContent) {
        mainContent.classList.add('fade-in');
    }
    
    // Add hover effects to interactive elements
    const interactiveElements = document.querySelectorAll('.btn, .feature-card, .step');
    interactiveElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Smooth scroll for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Initialize form validation
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    showFieldError(field, 'This field is required.');
                } else {
                    clearFieldError(field);
                }
            });
            
            // Validate message length
            const messageField = form.querySelector('textarea[name="message"]');
            if (messageField && messageField.value.length > 10000) {
                isValid = false;
                showFieldError(messageField, 'Message is too long. Maximum 10,000 characters allowed.');
            }
            
            // Validate password if present
            const passwordField = form.querySelector('input[name="password"]');
            if (passwordField && passwordField.value.length > 0) {
                if (passwordField.value.length < 6) {
                    isValid = false;
                    showFieldError(passwordField, 'Password must be at least 6 characters long.');
                } else if (passwordField.value.length > 100) {
                    isValid = false;
                    showFieldError(passwordField, 'Password is too long. Maximum 100 characters allowed.');
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please correct the errors above.', 'error');
            }
        });
    });
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    // Remove existing error
    clearFieldError(field);
    
    // Add error styling
    field.style.borderColor = 'var(--error-color)';
    field.style.boxShadow = '0 0 0 2px rgba(255, 0, 110, 0.2)';
    
    // Create error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.style.color = 'var(--error-color)';
    errorDiv.style.fontSize = '0.8rem';
    errorDiv.style.marginTop = '0.5rem';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Clear field error
 */
function clearFieldError(field) {
    field.style.borderColor = '';
    field.style.boxShadow = '';
    
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Initialize copy to clipboard functionality
 */
function initCopyToClipboard() {
    const copyButtons = document.querySelectorAll('[onclick*="copyToClipboard"]');
    copyButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            copyToClipboard();
        });
    });
}

/**
 * Enhanced copy to clipboard function
 */
function copyToClipboard() {
    const linkInput = document.getElementById('message-link');
    if (!linkInput) return;
    
    linkInput.select();
    linkInput.setSelectionRange(0, 99999);
    
    try {
        // Try modern clipboard API first
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(linkInput.value).then(() => {
                showCopySuccess();
            }).catch(() => {
                // Fallback to execCommand
                fallbackCopy();
            });
        } else {
            // Fallback for older browsers
            fallbackCopy();
        }
    } catch (err) {
        console.error('Failed to copy: ', err);
        showNotification('Failed to copy link. Please copy manually.', 'error');
    }
}

/**
 * Fallback copy method
 */
function fallbackCopy() {
    const linkInput = document.getElementById('message-link');
    const success = document.execCommand('copy');
    
    if (success) {
        showCopySuccess();
    } else {
        showNotification('Failed to copy link. Please copy manually.', 'error');
    }
}

/**
 * Show copy success feedback
 */
function showCopySuccess() {
    const copyBtn = document.querySelector('[onclick*="copyToClipboard"]');
    if (copyBtn) {
        const originalText = copyBtn.innerHTML;
        copyBtn.innerHTML = '<span class="btn-icon">✅</span>Copied!';
        copyBtn.style.background = 'var(--success-color)';
        copyBtn.style.color = 'var(--bg-primary)';
        
        setTimeout(() => {
            copyBtn.innerHTML = originalText;
            copyBtn.style.background = '';
            copyBtn.style.color = '';
        }, 2000);
    }
    
    showNotification('Link copied to clipboard!', 'success');
}

/**
 * Initialize password toggle functionality
 */
function initPasswordToggles() {
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            togglePassword(this);
        });
    });
}

/**
 * Toggle password visibility
 */
function togglePassword(toggleBtn) {
    const passwordInput = toggleBtn.parentNode.querySelector('input[type="password"], input[type="text"]');
    const toggleIcon = toggleBtn.querySelector('.toggle-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
        toggleIcon.title = 'Hide password';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁️';
        toggleIcon.title = 'Show password';
    }
}

/**
 * Initialize character counters
 */
function initCharacterCounters() {
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(textarea => {
        const counter = textarea.parentNode.querySelector('.char-counter span');
        if (counter) {
            // Update counter on input
            textarea.addEventListener('input', function() {
                counter.textContent = this.value.length;
                
                // Change color when approaching limit
                const percentage = (this.value.length / this.maxLength) * 100;
                if (percentage >= 90) {
                    counter.style.color = 'var(--warning-color)';
                } else if (percentage >= 75) {
                    counter.style.color = 'var(--text-muted)';
                } else {
                    counter.style.color = 'var(--text-muted)';
                }
            });
            
            // Initialize counter
            counter.textContent = textarea.value.length;
        }
    });
}

/**
 * Initialize loading states
 */
function initLoadingStates() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="loading"></span> Processing...';
                submitBtn.disabled = true;
                
                // Re-enable after a delay (in case of validation errors)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            }
        });
    });
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: var(--border-radius);
        color: white;
        font-weight: 600;
        z-index: 1000;
        max-width: 300px;
        box-shadow: var(--shadow-lg);
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    // Set background color based on type
    switch (type) {
        case 'success':
            notification.style.background = 'var(--success-color)';
            notification.style.color = 'var(--bg-primary)';
            break;
        case 'error':
            notification.style.background = 'var(--error-color)';
            break;
        case 'warning':
            notification.style.background = 'var(--warning-color)';
            notification.style.color = 'var(--bg-primary)';
            break;
        default:
            notification.style.background = 'var(--accent-color)';
    }
    
    notification.textContent = message;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 5 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

/**
 * Auto-hide alerts after 10 seconds
 */
function initAutoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 300);
        }, 10000);
    });
}

/**
 * Initialize auto-hide for alerts
 */
document.addEventListener('DOMContentLoaded', function() {
    initAutoHideAlerts();
});

/**
 * Utility function to debounce function calls
 */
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

/**
 * Utility function to throttle function calls
 */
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
    };
}

/**
 * Add smooth scrolling to all internal links
 */
function initSmoothScrolling() {
    const internalLinks = document.querySelectorAll('a[href^="#"]');
    internalLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Initialize smooth scrolling
document.addEventListener('DOMContentLoaded', function() {
    initSmoothScrolling();
});

/**
 * Add keyboard shortcuts
 */
function initKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + Enter to submit forms
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.closest('form')) {
                const form = activeElement.closest('form');
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.click();
                }
            }
        }
        
        // Escape to close modals or clear forms
        if (e.key === 'Escape') {
            const activeForm = document.querySelector('form:focus-within');
            if (activeForm) {
                activeForm.reset();
                showNotification('Form cleared', 'info');
            }
        }
    });
}

// Initialize keyboard shortcuts
document.addEventListener('DOMContentLoaded', function() {
    initKeyboardShortcuts();
});

/**
 * Add focus management for better accessibility
 */
function initFocusManagement() {
    // Focus first input in forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const firstInput = form.querySelector('input, textarea, select');
        if (firstInput) {
            firstInput.focus();
        }
    });
    
    // Add focus indicators
    const focusableElements = document.querySelectorAll('a, button, input, textarea, select');
    focusableElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.style.outline = '2px solid var(--primary-color)';
            this.style.outlineOffset = '2px';
        });
        
        element.addEventListener('blur', function() {
            this.style.outline = '';
            this.style.outlineOffset = '';
        });
    });
}

// Initialize focus management
document.addEventListener('DOMContentLoaded', function() {
    initFocusManagement();
}); 