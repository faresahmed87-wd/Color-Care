/**
 * Custom Form Validation Handler
 * Replaces browser default validation with custom styled messages
 */

(function() {
    'use strict';
    
    // Custom validation messages
    const messages = {
        valueMissing: {
            en: 'This field is required',
            ar: 'هذا الحقل مطلوب'
        },
        typeMismatch: {
            en: 'Please enter a valid email address',
            ar: 'يرجى إدخال عنوان بريد إلكتروني صحيح'
        },
        patternMismatch: {
            en: 'Please match the requested format',
            ar: 'يرجى مطابقة التنسيق المطلوب'
        },
        tooShort: {
            en: 'Please enter at least {min} characters',
            ar: 'يرجى إدخال {min} أحرف على الأقل'
        },
        tooLong: {
            en: 'Please enter no more than {max} characters',
            ar: 'يرجى إدخال ما لا يزيد عن {max} حرف'
        },
        rangeUnderflow: {
            en: 'Value is too low',
            ar: 'القيمة منخفضة جداً'
        },
        rangeOverflow: {
            en: 'Value is too high',
            ar: 'القيمة مرتفعة جداً'
        },
        stepMismatch: {
            en: 'Please enter a valid value',
            ar: 'يرجى إدخال قيمة صحيحة'
        },
        badInput: {
            en: 'Please enter a valid value',
            ar: 'يرجى إدخال قيمة صحيحة'
        },
        phoneLength: {
            en: 'Phone number must be exactly 10 digits',
            ar: 'رقم الهاتف يجب أن يحتوي على 10 أرقام بالضبط'
        }
    };
    
    // Get current language
    function getLang() {
        const html = document.documentElement;
        return html.lang === 'ar' ? 'ar' : 'en';
    }
    
    // Get validation message
    function getMessage(input) {
        const lang = getLang();
        
        // Special case: phone input must be exactly 10 digits (after +20)
        if (input.id === 'phone') {
            const digits = (input.value || '').replace(/\\D/g, '');
            if (input.validity.valueMissing) {
                return messages.valueMissing[lang] || messages.valueMissing.en;
            }
            if (digits.length && digits.length !== 10) {
                return messages.phoneLength[lang] || messages.phoneLength.en;
            }
        }

        if (input.validity.valueMissing) {
            return messages.valueMissing[lang] || messages.valueMissing.en;
        }
        if (input.validity.typeMismatch) {
            if (input.type === 'email') {
                return messages.typeMismatch[lang] || messages.typeMismatch.en;
            }
        }
        if (input.validity.patternMismatch) {
            return messages.patternMismatch[lang] || messages.patternMismatch.en;
        }
        if (input.validity.tooShort) {
            const msg = messages.tooShort[lang] || messages.tooShort.en;
            return msg.replace('{min}', input.minLength);
        }
        if (input.validity.tooLong) {
            const msg = messages.tooLong[lang] || messages.tooLong.en;
            return msg.replace('{max}', input.maxLength);
        }
        if (input.validity.rangeUnderflow) {
            return messages.rangeUnderflow[lang] || messages.rangeUnderflow.en;
        }
        if (input.validity.rangeOverflow) {
            return messages.rangeOverflow[lang] || messages.rangeOverflow.en;
        }
        if (input.validity.stepMismatch) {
            return messages.stepMismatch[lang] || messages.stepMismatch.en;
        }
        if (input.validity.badInput) {
            return messages.badInput[lang] || messages.badInput.en;
        }
        
        return input.validationMessage || 'Please fill out this field';
    }
    
    // Create custom validation message element
    function createMessageElement(message) {
        const msgEl = document.createElement('div');
        msgEl.className = 'validation-message';
        msgEl.textContent = message;
        return msgEl;
    }
    
    // Show custom validation message
    function showCustomMessage(input) {
        // Remove existing message
        const existing = input.parentElement.querySelector('.validation-message');
        if (existing) {
            existing.remove();
        }
        
        if (!input.validity.valid && input.value !== '') {
            const message = getMessage(input);
            const msgEl = createMessageElement(message);
            
            // Position message
            const rect = input.getBoundingClientRect();
            const parent = input.parentElement;
            parent.style.position = 'relative';
            
            msgEl.style.position = 'absolute';
            msgEl.style.top = (rect.height + 4) + 'px';
            msgEl.style.left = '0';
            
            parent.appendChild(msgEl);
            
            // Remove message after 5 seconds or on input
            setTimeout(() => {
                if (msgEl.parentElement) {
                    msgEl.remove();
                }
            }, 5000);
        }
    }
    
    // Handle form submission
    function handleFormSubmit(e) {
        const form = e.target;
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.validity.valid) {
                isValid = false;
                input.classList.add('invalid');
                showCustomMessage(input);
                
                // Focus first invalid input
                if (isValid === false && form.querySelector('.invalid') === input) {
                    input.focus();
                }
            } else {
                input.classList.remove('invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
        }
    }
    
    // Initialize validation for all forms
    function initValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            // Prevent default HTML5 validation bubble
            form.setAttribute('novalidate', 'novalidate');
            
            // Add submit handler
            form.addEventListener('submit', handleFormSubmit);
            
            // Add input handlers
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                // Add form-input class if not present
                if (!input.classList.contains('form-input')) {
                    input.classList.add('form-input');
                }
                
                // Handle invalid event
                input.addEventListener('invalid', function(e) {
                    e.preventDefault();
                    this.classList.add('invalid');
                    showCustomMessage(this);
                });
                
                // Handle input event
                input.addEventListener('input', function() {
                    if (this.validity.valid) {
                        this.classList.remove('invalid');
                        const msg = this.parentElement.querySelector('.validation-message');
                        if (msg) {
                            msg.remove();
                        }
                    }
                });
                
                // Handle blur event
                input.addEventListener('blur', function() {
                    if (!this.validity.valid && this.value !== '') {
                        showCustomMessage(this);
                    }
                });
            });
        });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initValidation);
    } else {
        initValidation();
    }
})();
