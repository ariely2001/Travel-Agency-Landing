# Webhook Forms WordPress Theme

A WordPress theme with integrated webhook functionality that allows form submissions to be sent directly to n8n workflows or other webhook endpoints.

## Features

- **Multiple Form Types**: Supports quick search, flight finder, hotel/tour filters, and contact forms
- **Webhook Integration**: Sends form data to configurable n8n endpoints
- **Client-side Validation**: Built-in form validation with real-time feedback
- **Ajax Submissions**: Form submissions without page reloads
- **Localized Messages**: Support for internationalized success/error messages
- **Customizer Integration**: Easy configuration of webhook URLs through WordPress Customizer
- **Responsive Design**: Mobile-friendly form layouts
- **Fallback Support**: WordPress AJAX fallback for cross-origin limitations

## Installation

1. Upload the theme folder to `/wp-content/themes/`
2. Activate the theme in WordPress admin under **Appearance > Themes**
3. Configure webhook URLs under **Appearance > Customize > Webhook Forms**

## Configuration

### Setting up n8n Webhooks

1. **Create n8n Workflows**: Set up workflows in n8n to handle form submissions
2. **Generate Webhook URLs**: For each form type, create a webhook trigger in n8n
3. **Configure in WordPress**: Add the webhook URLs in the Customizer

#### n8n Webhook Setup Example

```javascript
// n8n Webhook Trigger Configuration
{
  "httpMethod": "POST",
  "path": "webhook-forms",
  "responseMode": "responseNode",
  "options": {}
}
```

### WordPress Customizer Settings

Navigate to **Appearance > Customize > Webhook Forms** and configure the following:

#### Quick Search Webhook URL
- **Purpose**: Handles quick search form submissions
- **Form Fields**: `search_query`, `search_category`, `search_location`
- **Example**: `https://your-n8n-instance.com/webhook/quick-search`

#### Flight Finder Webhook URL
- **Purpose**: Processes flight search requests
- **Form Fields**: `departure_airport`, `arrival_airport`, `departure_date`, `return_date`, `passengers`, `flight_class`
- **Example**: `https://your-n8n-instance.com/webhook/flight-finder`

#### Hotel/Tour Filters Webhook URL
- **Purpose**: Manages hotel and tour search filters
- **Form Fields**: `destination`, `check_in`, `check_out`, `guests`, `property_type`, `price_range`, `amenities`
- **Example**: `https://your-n8n-instance.com/webhook/hotel-tour-filters`

#### Contact Form Webhook URL
- **Purpose**: Handles contact form submissions
- **Form Fields**: `name`, `email`, `phone`, `subject`, `message`, `contact_preference`, `newsletter`
- **Example**: `https://your-n8n-instance.com/webhook/contact-form`

## Form Implementation

### Adding Webhook Forms to Your Pages

Each form needs the `data-webhook` attribute to specify the webhook type:

```html
<form data-webhook="contact_form" method="post">
    <!-- Form fields here -->
    <button type="submit">Submit</button>
    <div class="form-feedback"></div>
</form>
```

### Available Form Types

| Form Type | Data Attribute | Description |
|-----------|----------------|-------------|
| Quick Search | `data-webhook="quick_search"` | General search functionality |
| Flight Finder | `data-webhook="flight_finder"` | Flight search and booking |
| Hotel/Tour Filters | `data-webhook="hotel_tour_filters"` | Accommodation and tour searches |
| Contact Form | `data-webhook="contact_form"` | Customer contact and support |

### Required HTML Structure

Each form should include:

1. **Data Webhook Attribute**: `data-webhook="form_type"`
2. **Feedback Container**: `<div class="form-feedback"></div>`
3. **Submit Button**: Standard HTML submit button
4. **Form Fields**: Appropriate input fields with validation attributes

```html
<div class="form-container">
    <form id="contact-form" data-webhook="contact_form" method="post">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="required" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="required" required>
        </div>
        <!-- Additional form fields -->
        <button type="submit" class="btn">Submit</button>
        <div class="form-feedback"></div>
    </form>
</div>
```

## Data Structure

### Form Submission Data

Each form submission includes:

```json
{
  "form_field_1": "value1",
  "form_field_2": "value2",
  "form_type": "contact_form",
  "submitted_at": "2024-01-15T10:30:00.000Z",
  "page_url": "https://yoursite.com/contact/",
  "user_agent": "Mozilla/5.0...",
  "nonce": "security_nonce_value"
}
```

### n8n Workflow Data Access

In your n8n workflow, access form data using:

```javascript
// Get all form data
const formData = $input.all()[0].json;

// Access specific fields
const name = formData.name;
const email = formData.email;
const formType = formData.form_type;

// Process based on form type
if (formType === 'contact_form') {
  // Handle contact form submission
}
```

## Styling

The theme includes basic form styling. You can customize the appearance:

### CSS Classes

- `.form-container`: Wrapper for form sections
- `.form-group`: Individual form field containers
- `.form-feedback`: Success/error message containers
- `.success`: Success message styling
- `.error`: Error message styling
- `.valid`: Valid field styling
- `.invalid`: Invalid field styling

### Custom CSS Example

```css
.form-container {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 8px;
    margin: 20px 0;
}

.form-feedback.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.form-feedback.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
```

## JavaScript API

### Global Events

The theme triggers custom events for form interactions:

```javascript
// Form submission success
$(document).on('webhookFormSuccess', function(event, data) {
    console.log('Form submitted successfully:', data);
    // Custom success handling
});

// Form submission error
$(document).on('webhookFormError', function(event, data) {
    console.log('Form submission failed:', data);
    // Custom error handling
});
```

### Manual Form Submission

You can trigger form submissions programmatically:

```javascript
// Submit a form manually
$('#contact-form').submit();

// Access the WebhookForms instance
const webhookForms = window.WebhookForms;

// Validate a specific field
webhookForms.validateField($('#email'));

// Validate entire form
const isValid = webhookForms.validateForm($('#contact-form'));
```

## Security Considerations

1. **Nonce Verification**: All submissions include WordPress nonces
2. **Data Sanitization**: Form data is sanitized before processing
3. **HTTPS**: Use HTTPS for webhook endpoints
4. **CORS**: Configure CORS headers on your webhook endpoints
5. **Rate Limiting**: Implement rate limiting on webhook endpoints

## Troubleshooting

### Common Issues

#### Form Not Submitting
- Check that `data-webhook` attribute is set correctly
- Verify webhook URL is configured in Customizer
- Check browser console for JavaScript errors

#### Webhook Not Receiving Data
- Verify webhook URL is accessible
- Check CORS configuration on webhook endpoint
- Test webhook endpoint with tools like Postman or curl

#### Validation Not Working
- Ensure required fields have `required` attribute
- Check that jQuery is properly loaded
- Verify forms.js is enqueued correctly

### Debug Mode

Enable WordPress debug mode to see detailed error information:

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### Testing Webhooks

Test your webhook endpoints with curl:

```bash
curl -X POST https://your-n8n-instance.com/webhook/contact-form \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "message": "Test message"
  }'
```

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This theme is licensed under the GPL v2 or later.

## Support

For support and questions:
- Create an issue in the repository
- Check the WordPress.org forums
- Review the troubleshooting section above