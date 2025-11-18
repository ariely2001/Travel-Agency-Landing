# Usage Guide: CSS Design System with RTL Support

## Quick Start Guide

### 1. Basic HTML Setup

For a standard LTR website:
```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Website</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
  <!-- Your content -->
</body>
</html>
```

For an RTL website (Arabic, Hebrew, etc.):
```html
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>موقعك الإلكتروني</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/rtl.css">
</head>
<body>
  <!-- Your content -->
</body>
</html>
```

## Common Layout Patterns

### 1. Hero Section with CTA

```html
<section class="section bg-gradient-primary">
  <div class="container">
    <div class="row align-center">
      <div class="col-12 col-md-6">
        <h1>Your Headline</h1>
        <p class="font-lg">Your compelling description goes here.</p>
        <div class="btn-group">
          <a href="#" class="btn btn-cta">Get Started</a>
          <a href="#" class="btn btn-outline-accent">Learn More</a>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <img src="hero.jpg" alt="Hero" class="img-fluid img-rounded" loading="lazy">
      </div>
    </div>
  </div>
</section>
```

### 2. Three-Column Feature Grid

```html
<section class="section bg-secondary">
  <div class="container">
    <h2 class="text-center mb-xl">Our Features</h2>
    <div class="row gap-lg">
      <div class="col-12 col-md-4">
        <div class="card card-primary">
          <div class="card-body">
            <h3 class="card-title">Feature One</h3>
            <p class="card-text">Description of feature one.</p>
            <a href="#" class="btn btn-primary btn-sm">Learn More</a>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card card-accent">
          <div class="card-body">
            <h3 class="card-title">Feature Two</h3>
            <p class="card-text">Description of feature two.</p>
            <a href="#" class="btn btn-accent btn-sm">Learn More</a>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card card-secondary">
          <div class="card-body">
            <h3 class="card-title">Feature Three</h3>
            <p class="card-text">Description of feature three.</p>
            <a href="#" class="btn btn-secondary btn-sm">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
```

### 3. Contact Form with Validation

```html
<section class="section">
  <div class="container container-md">
    <h2 class="text-center mb-xl">Contact Us</h2>
    <form id="contactForm">
      <div class="form-group">
        <label for="name" class="form-label">Full Name *</label>
        <input 
          type="text" 
          id="name" 
          class="form-control" 
          placeholder="John Doe"
          required
        >
      </div>

      <div class="form-group">
        <label for="email" class="form-label">Email Address *</label>
        <input 
          type="email" 
          id="email" 
          class="form-control" 
          placeholder="john@example.com"
          required
        >
        <small class="form-text">We'll never share your email.</small>
      </div>

      <div class="form-group">
        <label for="subject" class="form-label">Subject *</label>
        <select id="subject" class="form-control" required>
          <option value="">Select a subject</option>
          <option value="general">General Inquiry</option>
          <option value="support">Technical Support</option>
          <option value="sales">Sales Question</option>
        </select>
      </div>

      <div class="form-group">
        <label for="message" class="form-label">Message *</label>
        <textarea 
          id="message" 
          class="form-control" 
          placeholder="Your message here..."
          required
        ></textarea>
      </div>

      <div class="form-check">
        <input type="checkbox" id="subscribe" class="form-check-input">
        <label for="subscribe" class="form-check-label">
          Subscribe to our newsletter
        </label>
      </div>

      <button type="submit" class="btn btn-cta btn-block mt-lg">
        Send Message
      </button>
    </form>
  </div>
</section>
```

### 4. FAQ Accordion

```html
<section class="section bg-tertiary">
  <div class="container container-md">
    <h2 class="text-center mb-xl">Frequently Asked Questions</h2>
    <div class="accordion">
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button" type="button" aria-expanded="false">
            How do I get started?
          </button>
        </h3>
        <div class="accordion-collapse">
          <div class="accordion-body">
            Getting started is easy! Simply download the CSS files, include them in your HTML, and start using the classes as documented in the README.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button" type="button" aria-expanded="false">
            Is this framework responsive?
          </button>
        </h3>
        <div class="accordion-collapse">
          <div class="accordion-body">
            Yes! The framework is fully responsive with breakpoints for mobile, tablet, and desktop devices.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button" type="button" aria-expanded="false">
            Can I customize the colors?
          </button>
        </h3>
        <div class="accordion-collapse">
          <div class="accordion-body">
            Absolutely! All colors are defined as CSS custom properties. Simply override them in your own stylesheet.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.accordion-button').forEach(button => {
  button.addEventListener('click', function() {
    const expanded = this.getAttribute('aria-expanded') === 'true';
    document.querySelectorAll('.accordion-button').forEach(btn => {
      btn.setAttribute('aria-expanded', 'false');
      btn.nextElementSibling.style.display = 'none';
    });
    if (!expanded) {
      this.setAttribute('aria-expanded', 'true');
      this.nextElementSibling.style.display = 'block';
    }
  });
});
</script>
```

### 5. Responsive Navigation

```html
<nav class="navbar">
  <a href="/" class="navbar-brand">YourBrand</a>
  
  <button class="navbar-toggle" aria-label="Toggle navigation" id="navToggle">
    <span></span>
    <span></span>
    <span></span>
  </button>
  
  <ul class="navbar-nav" id="navMenu">
    <li class="nav-item">
      <a href="#home" class="nav-link active">Home</a>
    </li>
    <li class="nav-item">
      <a href="#features" class="nav-link">Features</a>
    </li>
    <li class="nav-item">
      <a href="#pricing" class="nav-link">Pricing</a>
    </li>
    <li class="nav-item">
      <a href="#about" class="nav-link">About</a>
    </li>
    <li class="nav-item">
      <a href="#contact" class="nav-link">Contact</a>
    </li>
  </ul>
</nav>

<script>
document.getElementById('navToggle').addEventListener('click', function() {
  document.getElementById('navMenu').classList.toggle('active');
});
</script>
```

## Responsive Design Best Practices

### Mobile-First Approach

Always start with mobile layout and enhance for larger screens:

```html
<!-- This will be full width on mobile, half on tablet, third on desktop -->
<div class="row">
  <div class="col-12 col-md-6 col-lg-4">Content 1</div>
  <div class="col-12 col-md-6 col-lg-4">Content 2</div>
  <div class="col-12 col-md-12 col-lg-4">Content 3</div>
</div>
```

### Hiding/Showing Elements

```html
<!-- Show only on mobile -->
<div class="d-block d-md-none">Mobile only</div>

<!-- Hide on mobile -->
<div class="d-none d-md-block">Desktop and tablet only</div>

<!-- Show only on tablet and up -->
<div class="d-none d-md-block d-lg-block">Tablet and desktop</div>
```

## Customization Examples

### Custom Color Theme

Create a `custom.css` file and load it after `main.css`:

```css
:root {
  --color-primary: #2196f3;
  --color-accent: #ff5722;
  --color-secondary: #4caf50;
}
```

### Custom Button Style

```css
.btn-custom {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
}

.btn-custom:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-xl);
}
```

### Custom Card Variant

```css
.card-highlight {
  border: 2px solid var(--color-accent);
  background: linear-gradient(to bottom, white, var(--bg-tertiary));
}
```

## Accessibility Tips

### 1. Always Use Semantic HTML

```html
<!-- Good -->
<button class="btn btn-primary">Click Me</button>

<!-- Bad -->
<div class="btn btn-primary" onclick="...">Click Me</div>
```

### 2. Include Skip Links

```html
<a href="#main-content" class="skip-link">Skip to main content</a>

<!-- Later in the page -->
<main id="main-content">
  <!-- Your main content -->
</main>
```

### 3. Proper Form Labels

```html
<!-- Always associate labels with inputs -->
<label for="username" class="form-label">Username</label>
<input type="text" id="username" class="form-control">
```

### 4. ARIA Attributes

```html
<!-- Accordion example -->
<button 
  class="accordion-button" 
  type="button" 
  aria-expanded="false"
  aria-controls="panel1"
>
  Panel Title
</button>
<div id="panel1" class="accordion-collapse">
  <!-- Content -->
</div>
```

## RTL-Specific Considerations

### Dynamic RTL/LTR Switching

If you need to support both RTL and LTR on the same site:

```html
<select id="languageSelector">
  <option value="en">English</option>
  <option value="ar">العربية</option>
</select>

<script>
document.getElementById('languageSelector').addEventListener('change', function(e) {
  const html = document.documentElement;
  const rtlStylesheet = document.getElementById('rtl-css');
  
  if (e.target.value === 'ar') {
    html.setAttribute('dir', 'rtl');
    html.setAttribute('lang', 'ar');
    if (!rtlStylesheet) {
      const link = document.createElement('link');
      link.id = 'rtl-css';
      link.rel = 'stylesheet';
      link.href = 'assets/css/rtl.css';
      document.head.appendChild(link);
    }
  } else {
    html.setAttribute('dir', 'ltr');
    html.setAttribute('lang', 'en');
    if (rtlStylesheet) {
      rtlStylesheet.remove();
    }
  }
});
</script>
```

## Performance Optimization

### Lazy Loading Images

```html
<!-- Use loading="lazy" for images below the fold -->
<img 
  src="image.jpg" 
  alt="Description" 
  loading="lazy" 
  class="img-fluid"
>
```

### JavaScript for Enhanced Lazy Loading

```javascript
if ('IntersectionObserver' in window) {
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.classList.add('loaded');
        observer.unobserve(img);
      }
    });
  });

  document.querySelectorAll('img[loading="lazy"]').forEach(img => {
    imageObserver.observe(img);
  });
}
```

## Common Patterns

### Modal/Dialog (requires custom JS)

```html
<button class="btn btn-primary" onclick="openModal()">Open Modal</button>

<div id="myModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1050;">
  <div class="container" style="margin-top: 10vh;">
    <div class="card">
      <div class="card-header">
        <h3>Modal Title</h3>
      </div>
      <div class="card-body">
        <p>Modal content goes here.</p>
        <button class="btn btn-accent" onclick="closeModal()">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function openModal() {
  document.getElementById('myModal').style.display = 'flex';
  document.getElementById('myModal').style.alignItems = 'flex-start';
}

function closeModal() {
  document.getElementById('myModal').style.display = 'none';
}
</script>
```

### Loading States

```html
<button class="btn btn-primary" id="loadingBtn">
  <span class="btn-text">Submit</span>
  <span class="btn-loader" style="display: none;">Loading...</span>
</button>

<script>
document.getElementById('loadingBtn').addEventListener('click', function() {
  this.disabled = true;
  this.querySelector('.btn-text').style.display = 'none';
  this.querySelector('.btn-loader').style.display = 'inline';
  
  // Simulate async operation
  setTimeout(() => {
    this.disabled = false;
    this.querySelector('.btn-text').style.display = 'inline';
    this.querySelector('.btn-loader').style.display = 'none';
  }, 2000);
});
</script>
```

## Testing Checklist

- [ ] Test on mobile (< 768px)
- [ ] Test on tablet (768px - 1024px)
- [ ] Test on desktop (> 1024px)
- [ ] Test keyboard navigation (Tab, Enter, Space, Arrow keys)
- [ ] Test with screen reader
- [ ] Test focus states (use Tab key)
- [ ] Test RTL mode if applicable
- [ ] Test with reduced motion preference
- [ ] Validate HTML
- [ ] Check color contrast ratios

## Troubleshooting

### Issue: Columns not stacking on mobile
**Solution**: Use responsive column classes
```html
<!-- Change from: -->
<div class="col-4">

<!-- To: -->
<div class="col-12 col-md-4">
```

### Issue: RTL not working
**Solution**: Ensure you have:
1. `dir="rtl"` on `<html>` tag
2. `rtl.css` loaded after `main.css`
3. Appropriate language code (e.g., `lang="ar"`)

### Issue: Buttons not full width on mobile
**Solution**: Add responsive classes
```html
<button class="btn btn-primary btn-block d-sm-inline-flex">
  Button
</button>
```

## Additional Resources

- See `example.html` for complete LTR implementation
- See `example-rtl.html` for complete RTL implementation
- Refer to `README.md` for complete component reference
