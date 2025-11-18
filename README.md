# CSS Design System with RTL Support

A comprehensive, modern CSS framework featuring a turquoise/blue base palette with orange accents, complete RTL (Right-to-Left) support, and responsive design patterns.

## Features

- **Modern Color Palette**: Turquoise/blue base colors with vibrant orange accents
- **Full RTL Support**: Dedicated RTL stylesheet for right-to-left languages (Arabic, Hebrew, etc.)
- **Responsive Design**: Mobile-first approach with breakpoints for all screen sizes
- **Accessibility**: WCAG compliant with keyboard navigation, focus states, and screen reader support
- **Component Library**: Buttons, cards, forms, navigation, accordions, toggles, and more
- **Lazy Loading**: Built-in styles for lazy-loaded images
- **CSS Variables**: Easy customization through CSS custom properties
- **Zero Dependencies**: Pure CSS with no external dependencies

## File Structure

```
assets/
  css/
    main.css     # Main stylesheet with all components and utilities
    rtl.css      # RTL-specific overrides
example.html     # LTR example demonstrating all components
example-rtl.html # RTL example (Arabic) demonstrating all components
```

## Getting Started

### LTR (Left-to-Right) Setup

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
  <!-- Your content here -->
</body>
</html>
```

### RTL (Right-to-Left) Setup

```html
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/rtl.css">
</head>
<body>
  <!-- Your content here -->
</body>
</html>
```

## Color Palette

### Primary Colors (Turquoise/Blue)
- `--color-primary`: #00b4d8 (Main turquoise)
- `--color-primary-light`: #48cae4
- `--color-primary-lighter`: #90e0ef
- `--color-primary-dark`: #0096c7
- `--color-primary-darker`: #023e8a

### Secondary Colors (Teal)
- `--color-secondary`: #06d6a0
- `--color-secondary-light`: #40e0d0
- `--color-secondary-dark`: #048a81

### Accent Colors (Orange)
- `--color-accent`: #ff8c42
- `--color-accent-light`: #ffa563
- `--color-accent-dark`: #e67635
- `--color-accent-hover`: #ff7420

## Components

### Buttons

```html
<!-- Primary Button -->
<button class="btn btn-primary">Primary Button</button>

<!-- Accent Button -->
<button class="btn btn-accent">Accent Button</button>

<!-- CTA Button -->
<button class="btn btn-cta">Call to Action</button>

<!-- Outline Button -->
<button class="btn btn-outline-primary">Outline Button</button>

<!-- Sizes -->
<button class="btn btn-primary btn-sm">Small</button>
<button class="btn btn-primary">Regular</button>
<button class="btn btn-primary btn-lg">Large</button>

<!-- Block Button -->
<button class="btn btn-primary btn-block">Full Width</button>
```

### Cards

```html
<div class="card card-primary">
  <div class="card-header">
    Card Header
  </div>
  <div class="card-body">
    <h3 class="card-title">Card Title</h3>
    <p class="card-text">Card content goes here.</p>
    <button class="btn btn-primary">Action</button>
  </div>
  <div class="card-footer">
    Card Footer
  </div>
</div>
```

### Forms

```html
<form>
  <div class="form-group">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" class="form-control" placeholder="your@email.com">
    <small class="form-text">Helper text</small>
  </div>
  
  <div class="form-check">
    <input type="checkbox" id="agree" class="form-check-input">
    <label for="agree" class="form-check-label">I agree</label>
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
```

### Navigation

```html
<nav class="navbar">
  <a href="#" class="navbar-brand">Brand</a>
  <button class="navbar-toggle">
    <span></span>
    <span></span>
    <span></span>
  </button>
  <ul class="navbar-nav">
    <li class="nav-item"><a href="#" class="nav-link active">Home</a></li>
    <li class="nav-item"><a href="#" class="nav-link">About</a></li>
    <li class="nav-item"><a href="#" class="nav-link">Contact</a></li>
  </ul>
</nav>
```

### Accordions

```html
<div class="accordion">
  <div class="accordion-item">
    <h3 class="accordion-header">
      <button class="accordion-button" type="button" aria-expanded="false">
        Accordion Title
      </button>
    </h3>
    <div class="accordion-collapse">
      <div class="accordion-body">
        Accordion content goes here.
      </div>
    </div>
  </div>
</div>
```

### Toggle Switches

```html
<label class="toggle-switch">
  <input type="checkbox" class="toggle-switch-input">
  <span class="toggle-switch-slider"></span>
  <span class="toggle-switch-label">Enable feature</span>
</label>
```

## Grid System

The framework includes a 12-column responsive grid system:

```html
<div class="container">
  <div class="row">
    <div class="col-12 col-md-6 col-lg-4">Column 1</div>
    <div class="col-12 col-md-6 col-lg-4">Column 2</div>
    <div class="col-12 col-md-12 col-lg-4">Column 3</div>
  </div>
</div>
```

## Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

Breakpoint-specific classes:
- `.col-sm-*` for mobile
- `.col-md-*` for tablet
- `.col-lg-*` for desktop

## Utility Classes

### Display
- `.d-none`, `.d-block`, `.d-flex`, `.d-grid`, `.d-inline-flex`

### Flexbox
- `.flex-row`, `.flex-column`, `.flex-wrap`
- `.justify-start`, `.justify-center`, `.justify-between`, `.justify-around`
- `.align-start`, `.align-center`, `.align-end`

### Text Alignment
- `.text-left`, `.text-center`, `.text-right`, `.text-justify`

### Colors
- `.text-primary`, `.text-secondary`, `.text-accent`
- `.bg-primary`, `.bg-secondary`, `.bg-dark`

### Spacing
Margin and padding utilities from `xs` to `xl`:
- `.m-md`, `.mt-lg`, `.mb-xl`, `.ml-sm`, `.mr-md`
- `.p-md`, `.pt-lg`, `.pb-xl`, `.pl-sm`, `.pr-md`

## Accessibility Features

- **Keyboard Navigation**: All interactive elements are keyboard accessible
- **Focus States**: Visible focus indicators on all focusable elements
- **ARIA Attributes**: Proper ARIA labels and roles
- **Screen Reader Support**: Screen reader only content with `.sr-only`
- **Skip Links**: `.skip-link` for quick navigation
- **Reduced Motion**: Respects `prefers-reduced-motion` user preference

## Lazy Loading Images

```html
<img src="image.jpg" alt="Description" loading="lazy" class="img-fluid">
```

The framework includes automatic fade-in animation for lazy-loaded images using Intersection Observer.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## Customization

All colors, spacing, and typography are defined as CSS custom properties at the `:root` level. You can easily customize the theme by overriding these variables:

```css
:root {
  --color-primary: #your-color;
  --spacing-md: 1.5rem;
  --font-family-base: 'Your Font', sans-serif;
}
```

## RTL Considerations

When using RTL mode:
1. Add `dir="rtl"` to your HTML element
2. Include both `main.css` and `rtl.css`
3. Use appropriate language code (e.g., `lang="ar"` for Arabic)

The RTL stylesheet automatically mirrors:
- Text alignment
- Padding and margins
- Flex direction
- Navigation layout
- Form elements
- Toggle switches
- All directional properties

## License

This is a design system template. Feel free to use and modify according to your needs.

## Examples

See `example.html` for LTR (English) examples and `example-rtl.html` for RTL (Arabic) examples demonstrating all components and features.
