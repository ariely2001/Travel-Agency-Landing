# Travel Agency Landing WordPress Theme

A modern, responsive WordPress theme designed specifically for travel agencies, tour operators, and travel bloggers. This theme provides a professional landing page layout with sections for destinations, services, testimonials, and contact information.

## Features

- **Responsive Design**: Works perfectly on all devices - desktop, tablet, and mobile
- **Custom Logo Support**: Upload your own logo through the WordPress Customizer
- **Featured Images**: Support for post thumbnails and featured images
- **Custom Navigation Menu**: Easy-to-manage primary navigation menu
- **HTML5 Semantic Markup**: Modern, accessible HTML5 structure
- **Translation Ready**: Full internationalization support with .pot files
- **Search Engine Optimized**: Built with SEO best practices in mind
- **Accessibility Compliant**: Follows WordPress accessibility standards
- **Custom Colors & Fonts**: Easily customizable through the WordPress Customizer
- **Cross-Browser Compatible**: Works on all modern browsers

## Theme Structure

```
travel-agency-landing/
├── style.css                    # Main stylesheet with theme metadata
├── functions.php                # Theme functions and setup
├── header.php                   # Header template
├── footer.php                   # Footer template
├── front-page.php               # Front page template
├── template-tags.php            # Template helper functions
├── assets/
│   ├── css/
│   │   ├── main.css            # Main CSS styles
│   │   └── rtl.css             # RTL language support
│   ├── js/
│   │   └── navigation.js       # Navigation JavaScript
│   └── img/
│       └── destination-placeholder.jpg  # Placeholder image
└── README.md                    # This file
```

## Installation

### Method 1: WordPress Admin Dashboard (Recommended)

1. **Download the Theme**
   - Download the theme files as a ZIP archive
   - Make sure the ZIP contains the `travel-agency-landing` folder with all theme files

2. **Upload to WordPress**
   - Log in to your WordPress admin dashboard
   - Navigate to **Appearance → Themes**
   - Click **Add New** button
   - Click **Upload Theme** button
   - Choose the theme ZIP file and click **Install Now**

3. **Activate the Theme**
   - After installation, click **Activate** button
   - Or navigate to **Appearance → Themes** and click **Activate** on the Travel Agency Landing theme

### Method 2: Manual FTP Upload

1. **Extract the Theme Files**
   - Extract the downloaded ZIP file to your local computer
   - You should have a folder named `travel-agency-landing`

2. **Upload via FTP**
   - Connect to your website using an FTP client
   - Navigate to `/wp-content/themes/` directory
   - Upload the entire `travel-agency-landing` folder to this directory

3. **Activate the Theme**
   - Log in to your WordPress admin dashboard
   - Navigate to **Appearance → Themes**
   - Find "Travel Agency Landing" in the list and click **Activate**

## Initial Setup

### 1. Configure Site Identity

1. Go to **Settings → General**
   - Set your **Site Title** (e.g., "Amazing Travel Agency")
   - Set your **Tagline** (e.g., "Your Gateway to Adventure")
   - Set your **WordPress Address (URL)** and **Site Address (URL)**
   - Set your **Administration Email Address**

### 2. Set Up Custom Logo

1. Go to **Appearance → Customize**
2. Click on **Site Identity**
3. Click **Select Logo** to upload your custom logo
4. Adjust logo size if needed
5. Click **Publish** to save changes

### 3. Configure Navigation Menu

1. Go to **Appearance → Menus**
2. Click **Create a new menu**
3. Enter a menu name (e.g., "Main Menu")
4. Add menu items (pages, posts, custom links, etc.)
5. Under **Menu Settings**, check **Primary Menu**
6. Click **Save Menu**

### 4. Set Static Front Page

1. Go to **Settings → Reading**
2. Under **Front page displays**, select **A static page**
3. For **Front page**, select a page (or create one first)
4. For **Posts page**, select another page if you want a blog
5. Click **Save Changes**

**Note**: This theme includes a custom `front-page.php` template that will automatically be used when you set a static front page.

### 5. Customize Theme Colors and Fonts

1. Go to **Appearance → Customize**
2. Explore the available options:
   - **Site Identity**: Logo, title, tagline
   - **Colors**: Background, header, link colors
   - **Typography**: Font families and sizes
   - **Header Options**: Header layout and styling
   - **Footer Options**: Footer content and layout

## Front Page Sections

The front page template (`front-page.php`) includes the following sections:

### Hero Section
- Main headline and call-to-action
- Primary and secondary action buttons
- Full-width background gradient

### Destinations Section
- Grid layout for featured destinations
- Image cards with titles and descriptions
- Hover effects and animations

### Services Section
- Four-column grid for travel services
- Icons and descriptions for each service
- Responsive layout that adapts to screen size

### Contact Section
- Contact information display
- Placeholder for contact form
- Two-column layout on desktop

## Customization Guide

### Adding Your Own Images

1. **Destination Images**:
   - Replace `assets/img/destination-placeholder.jpg` with your own images
   - Recommended size: 400x300 pixels
   - Use JPG format for photos, PNG for graphics

2. **Custom Images**:
   - Upload additional images to `assets/img/` folder
   - Reference them in template files using `get_template_directory_uri()`

### Modifying Colors

Edit the main CSS file in `assets/css/main.css`:

```css
/* Primary brand color */
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --text-color: #2c3e50;
    --accent-color: #3498db;
}
```

### Adding Custom Sections

1. Create new section in `front-page.php`
2. Add corresponding styles to `assets/css/main.css`
3. Add JavaScript functionality to `assets/js/navigation.js` if needed

## Child Theme Development

To customize the theme safely, create a child theme:

1. Create a new folder: `/wp-content/themes/travel-agency-landing-child/`

2. Create `style.css`:
```css
/*
Theme Name: Travel Agency Landing Child
Template: travel-agency-landing
*/

@import url("../travel-agency-landing/style.css");

/* Add your custom styles here */
```

3. Create `functions.php`:
```php
<?php
add_action('wp_enqueue_scripts', 'travel_agency_landing_child_enqueue_styles');
function travel_agency_landing_child_enqueue_styles() {
    wp_enqueue_style('travel-agency-landing-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('travel-agency-landing-style'),
        wp_get_theme()->get('Version')
    );
}
```

## Plugin Recommendations

Enhance your travel agency website with these WordPress plugins:

- **Contact Form 7**: Create custom contact forms
- **WP Travel Engine**: Complete travel booking solution
- **Yoast SEO**: Improve your search engine optimization
- **Smush**: Image optimization and compression
- **W3 Total Cache**: Improve website performance
- **Wordfence Security**: Protect your website from threats

## Browser Support

- Chrome (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Edge (latest 2 versions)
- Internet Explorer 11 (limited support)

## Support

For theme support and documentation:

1. **WordPress Codex**: [https://codex.wordpress.org/](https://codex.wordpress.org/)
2. **Theme Developer Handbook**: [https://developer.wordpress.org/themes/](https://developer.wordpress.org/themes/)
3. **WordPress Forums**: [https://wordpress.org/support/](https://wordpress.org/support/)

## License

This theme is licensed under the GNU General Public License v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Responsive design implementation
- Custom logo and menu support
- Front page template with travel-focused sections
- Accessibility and SEO optimizations
- Translation-ready structure

---

**Note**: This is a starter theme designed to be customized for specific travel agency needs. Modify the templates, styles, and functionality to match your brand and requirements.