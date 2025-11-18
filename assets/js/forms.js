/**
 * Webhook Forms JavaScript
 * Handles form submissions and sends data to n8n webhooks
 */

(function($) {
    'use strict';

    // Form handler class
    var WebhookForms = {
        
        init: function() {
            this.bindEvents();
            this.setupFormValidation();
        },

        bindEvents: function() {
            var self = this;
            
            // Intercept form submissions for all landing forms
            $(document).on('submit', 'form[data-webhook]', function(e) {
                e.preventDefault();
                self.handleFormSubmit($(this));
            });

            // Real-time validation
            $(document).on('blur', 'form[data-webhook] input[required], form[data-webhook] textarea[required], form[data-webhook] select[required]', function() {
                self.validateField($(this));
            });

            // Clear feedback on input change
            $(document).on('input', 'form[data-webhook] input, form[data-webhook] textarea, form[data-webhook] select', function() {
                var $form = $(this).closest('form');
                $form.find('.form-feedback').removeClass('show');
            });
        },

        setupFormValidation: function() {
            // Add HTML5 validation attributes dynamically if needed
            $('form[data-webhook]').each(function() {
                var $form = $(this);
                
                // Add required attribute validation
                $form.find('input, textarea, select').each(function() {
                    var $field = $(this);
                    if ($field.attr('required') === undefined && $field.hasClass('required')) {
                        $field.attr('required', 'required');
                    }
                });
            });
        },

        validateField: function($field) {
            var isValid = true;
            var value = $field.val().trim();
            var fieldType = $field.attr('type') || $field.prop('tagName').toLowerCase();
            
            // Remove previous validation states
            $field.removeClass('valid invalid');
            $field.siblings('.field-error').remove();

            // Required field validation
            if ($field.attr('required') && !value) {
                isValid = false;
                this.showFieldError($field, 'This field is required');
            }

            // Email validation
            if (isValid && fieldType === 'email' && value) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    isValid = false;
                    this.showFieldError($field, 'Please enter a valid email address');
                }
            }

            // Phone validation (basic)
            if (isValid && (fieldType === 'tel' || $field.hasClass('phone')) && value) {
                var phoneRegex = /^[\d\s\-\+\(\)]+$/;
                if (!phoneRegex.test(value) || value.replace(/\D/g, '').length < 10) {
                    isValid = false;
                    this.showFieldError($field, 'Please enter a valid phone number');
                }
            }

            // Add validation class
            $field.addClass(isValid ? 'valid' : 'invalid');
            
            return isValid;
        },

        showFieldError: function($field, message) {
            $field.addClass('invalid');
            if ($field.siblings('.field-error').length === 0) {
                $field.after('<span class="field-error" style="color: #dc3545; font-size: 12px; margin-top: 5px; display: block;">' + message + '</span>');
            }
        },

        validateForm: function($form) {
            var self = this;
            var isValid = true;
            
            $form.find('input[required], textarea[required], select[required]').each(function() {
                if (!self.validateField($(this))) {
                    isValid = false;
                }
            });
            
            return isValid;
        },

        handleFormSubmit: function($form) {
            var self = this;
            
            // Validate form first
            if (!this.validateForm($form)) {
                this.showFormFeedback($form, 'error', webhookForms.messages.validation);
                return;
            }

            // Show loading state
            this.setFormLoading($form, true);
            
            // Get form data
            var formData = this.serializeFormData($form);
            var formType = $form.data('webhook');
            var webhookUrl = webhookForms.webhooks[formType] || $form.data('webhook-url');

            // Check if webhook URL is configured
            if (!webhookUrl) {
                this.showFormFeedback($form, 'error', 'Webhook URL not configured for this form');
                this.setFormLoading($form, false);
                return;
            }

            // Send data to webhook
            this.sendToWebhook(webhookUrl, formData, formType)
                .done(function(response) {
                    self.handleWebhookSuccess($form, response, formData);
                })
                .fail(function(xhr, status, error) {
                    self.handleWebhookError($form, xhr, status, error);
                })
                .always(function() {
                    self.setFormLoading($form, false);
                });
        },

        serializeFormData: function($form) {
            var formData = {};
            
            // Serialize form data
            $form.serializeArray().forEach(function(field) {
                if (field.name && field.value) {
                    // Handle multiple values for checkboxes and multi-selects
                    if (formData[field.name]) {
                        if (Array.isArray(formData[field.name])) {
                            formData[field.name].push(field.value);
                        } else {
                            formData[field.name] = [formData[field.name], field.value];
                        }
                    } else {
                        formData[field.name] = field.value;
                    }
                }
            });

            // Add form metadata
            formData.form_type = $form.data('webhook');
            formData.submitted_at = new Date().toISOString();
            formData.page_url = window.location.href;
            formData.user_agent = navigator.userAgent;
            
            // Add WordPress specific data if available
            if (webhookForms.nonce) {
                formData.nonce = webhookForms.nonce;
            }
            if (webhookForms.ajaxurl) {
                formData.action = 'webhook_forms_submit';
            }

            return formData;
        },

        sendToWebhook: function(webhookUrl, formData, formType) {
            // Try direct webhook submission first
            var directPromise = $.ajax({
                url: webhookUrl,
                method: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                timeout: 15000,
                crossDomain: true
            });

            // Fallback to WordPress AJAX if direct submission fails
            var fallbackPromise = directPromise.fail(function() {
                if (webhookForms.ajaxurl) {
                    return $.ajax({
                        url: webhookForms.ajaxurl,
                        method: 'POST',
                        data: formData,
                        timeout: 15000
                    });
                } else {
                    return $.Deferred().reject('No fallback available');
                }
            });

            return fallbackPromise;
        },

        handleWebhookSuccess: function($form, response, formData) {
            var successMessage = webhookForms.messages.success;
            
            // Try to extract custom message from response
            if (response && response.data && response.data.message) {
                successMessage = response.data.message;
            } else if (response && response.message) {
                successMessage = response.message;
            }

            // Show success feedback
            this.showFormFeedback($form, 'success', successMessage);
            
            // Clear form if successful
            if (!$form.data('keep-data')) {
                this.clearForm($form);
            }

            // Trigger custom event
            $(document).trigger('webhookFormSuccess', {
                form: $form,
                response: response,
                formData: formData
            });
        },

        handleWebhookError: function($form, xhr, status, error) {
            var errorMessage = webhookForms.messages.error;
            
            // Try to extract specific error message
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.status === 0) {
                errorMessage = 'Network error. Please check your connection and try again.';
            } else if (xhr.status === 404) {
                errorMessage = 'Webhook endpoint not found. Please check the configuration.';
            } else if (xhr.status === 500) {
                errorMessage = 'Server error. Please try again later.';
            }

            this.showFormFeedback($form, 'error', errorMessage);

            // Trigger custom event
            $(document).trigger('webhookFormError', {
                form: $form,
                xhr: xhr,
                status: status,
                error: error
            });
        },

        showFormFeedback: function($form, type, message) {
            var $feedback = $form.find('.form-feedback');
            
            if ($feedback.length === 0) {
                $feedback = $('<div class="form-feedback"></div>');
                $form.append($feedback);
            }

            $feedback.removeClass('success error show')
                     .addClass(type + ' show')
                     .text(message);

            // Auto-hide success messages after 5 seconds
            if (type === 'success') {
                setTimeout(function() {
                    $feedback.removeClass('show');
                }, 5000);
            }

            // Scroll to feedback message
            $('html, body').animate({
                scrollTop: $feedback.offset().top - 100
            }, 300);
        },

        setFormLoading: function($form, loading) {
            var $submitBtn = $form.find('button[type="submit"], input[type="submit"]');
            
            if (loading) {
                $submitBtn.prop('disabled', true).addClass('loading');
                if (!$submitBtn.data('original-text')) {
                    $submitBtn.data('original-text', $submitBtn.text());
                }
                $submitBtn.text('Submitting...');
            } else {
                $submitBtn.prop('disabled', false).removeClass('loading');
                $submitBtn.text($submitBtn.data('original-text') || 'Submit');
            }
        },

        clearForm: function($form) {
            $form[0].reset();
            $form.find('.valid, .invalid').removeClass('valid invalid');
            $form.find('.field-error').remove();
        }
    };

    // Initialize when DOM is ready
    $(document).ready(function() {
        // Check if webhookForms object is available
        if (typeof webhookForms !== 'undefined') {
            WebhookForms.init();
        } else {
            console.warn('webhookForms object not found. Please check wp_localize_script configuration.');
        }
    });

    // Expose to global scope for external use
    window.WebhookForms = WebhookForms;

})(jQuery);