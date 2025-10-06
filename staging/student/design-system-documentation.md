# Youni Student Design System Documentation

## Overview

The Youni Student Design System is a comprehensive collection of reusable components, design tokens, and guidelines that ensure consistency across the student platform. It provides a unified visual language and user experience for all student-facing interfaces.

## Table of Contents

1. [Getting Started](#getting-started)
2. [Design Tokens](#design-tokens)
3. [Typography](#typography)
4. [Components](#components)
5. [Utilities](#utilities)
6. [Best Practices](#best-practices)
7. [Browser Support](#browser-support)
8. [Contributing](#contributing)

## Getting Started

### Installation

To use the design system in your project, simply include the CSS file:

```html
<link rel="stylesheet" href="design-system.css">
```

### Basic Usage

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Page</title>
    <link rel="stylesheet" href="design-system.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Youni</h1>
        <p>This is a paragraph using the design system.</p>
        <button class="btn btn-primary">Get Started</button>
    </div>
</body>
</html>
```

## Design Tokens

Design tokens are the foundational elements of the design system. They define colors, typography, spacing, and other visual properties.

### Colors

#### Primary Colors
- `--primary-color`: #4f235f (Main brand color)
- `--primary-light`: #6a4c93 (Lighter variant)
- `--primary-dark`: #3a1a47 (Darker variant)

#### Secondary Colors
- `--secondary-color`: #6c757d (Neutral gray)
- `--secondary-light`: #adb5bd (Light gray)
- `--secondary-dark`: #495057 (Dark gray)

#### Status Colors
- `--success-color`: #28a745 (Green)
- `--warning-color`: #ffc107 (Yellow)
- `--danger-color`: #dc3545 (Red)
- `--info-color`: #17a2b8 (Blue)

#### Neutral Colors
- `--white`: #ffffff
- `--light-bg`: #f8f9fa
- `--light-gray`: #e9ecef
- `--dark-gray`: #343a40
- `--black`: #000000

### Typography

#### Font Families
- Primary: `'Segoe UI', Tahoma, Geneva, Verdana, sans-serif`
- Heading: `'Poppins', sans-serif`

#### Font Sizes
- `--font-size-xs`: 0.75rem (12px)
- `--font-size-sm`: 0.875rem (14px)
- `--font-size-base`: 1rem (16px)
- `--font-size-lg`: 1.125rem (18px)
- `--font-size-xl`: 1.25rem (20px)
- `--font-size-2xl`: 1.5rem (24px)
- `--font-size-3xl`: 1.875rem (30px)
- `--font-size-4xl`: 2.25rem (36px)
- `--font-size-5xl`: 3rem (48px)

#### Font Weights
- `--font-weight-light`: 300
- `--font-weight-normal`: 400
- `--font-weight-medium`: 500
- `--font-weight-semibold`: 600
- `--font-weight-bold`: 700
- `--font-weight-extrabold`: 800

### Spacing

- `--spacing-xs`: 0.25rem (4px)
- `--spacing-sm`: 0.5rem (8px)
- `--spacing-md`: 1rem (16px)
- `--spacing-lg`: 1.5rem (24px)
- `--spacing-xl`: 2rem (32px)
- `--spacing-2xl`: 3rem (48px)
- `--spacing-3xl`: 4rem (64px)

### Border Radius

- `--border-radius-sm`: 4px
- `--border-radius-md`: 8px
- `--border-radius-lg`: 12px
- `--border-radius-xl`: 16px
- `--border-radius-full`: 50px

### Shadows

- `--shadow-sm`: 0 1px 2px rgba(0, 0, 0, 0.05)
- `--shadow-md`: 0 4px 6px rgba(0, 0, 0, 0.1)
- `--shadow-lg`: 0 8px 15px rgba(0, 0, 0, 0.15)
- `--shadow-xl`: 0 20px 25px rgba(0, 0, 0, 0.1)
- `--shadow-2xl`: 0 25px 50px rgba(0, 0, 0, 0.25)

## Typography

### Headings

```html
<h1>Main Title</h1>
<h2>Section Title</h2>
<h3>Subsection</h3>
<h4>Card Title</h4>
<h5>Small Title</h5>
<h6>Label</h6>
```

### Text Styles

```html
<p class="text-primary">Primary colored text</p>
<p class="text-secondary">Secondary colored text</p>
<p class="text-success">Success colored text</p>
<p class="text-warning">Warning colored text</p>
<p class="text-danger">Danger colored text</p>
<p class="text-info">Info colored text</p>
```

### Font Sizes

```html
<p class="text-xs">Extra small text</p>
<p class="text-sm">Small text</p>
<p>Regular text</p>
<p class="text-lg">Large text</p>
<p class="text-xl">Extra large text</p>
<p class="text-2xl">2X large text</p>
```

### Font Weights

```html
<p class="font-light">Light weight</p>
<p class="font-normal">Normal weight</p>
<p class="font-medium">Medium weight</p>
<p class="font-semibold">Semibold weight</p>
<p class="font-bold">Bold weight</p>
```

## Components

### Buttons

#### Basic Buttons

```html
<button class="btn btn-primary">Primary Button</button>
<button class="btn btn-secondary">Secondary Button</button>
<button class="btn btn-accent">Accent Button</button>
<button class="btn btn-success">Success Button</button>
<button class="btn btn-warning">Warning Button</button>
<button class="btn btn-danger">Danger Button</button>
<button class="btn btn-info">Info Button</button>
```

#### Outline Buttons

```html
<button class="btn btn-outline-primary">Outline Primary</button>
<button class="btn btn-outline-secondary">Outline Secondary</button>
<button class="btn btn-ghost">Ghost Button</button>
```

#### Button Sizes

```html
<button class="btn btn-primary btn-sm">Small Button</button>
<button class="btn btn-primary">Regular Button</button>
<button class="btn btn-primary btn-lg">Large Button</button>
<button class="btn btn-primary btn-xl">Extra Large Button</button>
```

#### Button States

```html
<button class="btn btn-primary">Normal Button</button>
<button class="btn btn-primary" disabled>Disabled Button</button>
<button class="btn btn-primary btn-loading">Loading Button</button>
```

#### Buttons with Icons

```html
<button class="btn btn-primary">
    <i class="fas fa-star"></i> Button with Icon
</button>
```

### Cards

#### Basic Card

```html
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Card Title</h5>
        <p class="card-text">Card content goes here.</p>
        <button class="btn btn-primary">Action</button>
    </div>
</div>
```

#### Card with Header and Footer

```html
<div class="card">
    <div class="card-header">Card Header</div>
    <div class="card-body">
        <h5 class="card-title">Card Title</h5>
        <p class="card-text">Card content.</p>
    </div>
    <div class="card-footer">Card Footer</div>
</div>
```

#### Card Variants

```html
<div class="card card-primary">Primary Card</div>
<div class="card card-success">Success Card</div>
<div class="card card-warning">Warning Card</div>
<div class="card card-danger">Danger Card</div>
<div class="card card-info">Info Card</div>
<div class="card card-gradient">Gradient Card</div>
```

### Forms

#### Text Inputs

```html
<div class="form-group">
    <label class="form-label">Full Name</label>
    <input type="text" class="form-control" placeholder="Enter your name">
</div>
```

#### Select Dropdown

```html
<div class="form-group">
    <label class="form-label">Country</label>
    <select class="form-control form-select">
        <option>Select country</option>
        <option>United States</option>
        <option>Canada</option>
    </select>
</div>
```

#### Checkboxes and Radio Buttons

```html
<div class="form-check">
    <input type="checkbox" class="form-check-input" id="checkbox1">
    <label class="form-check-label" for="checkbox1">Checkbox option</label>
</div>

<div class="form-check">
    <input type="radio" class="form-check-input" name="radio" id="radio1">
    <label class="form-check-label" for="radio1">Radio option</label>
</div>
```

#### Form States

```html
<!-- Valid state -->
<input type="text" class="form-control is-valid" value="Valid input">
<div class="form-feedback valid-feedback">This field is valid!</div>

<!-- Invalid state -->
<input type="text" class="form-control is-invalid" value="Invalid input">
<div class="form-feedback invalid-feedback">This field has an error!</div>

<!-- Disabled state -->
<input type="text" class="form-control" value="Disabled input" disabled>
```

### Alerts

```html
<div class="alert alert-primary">
    <i class="fas fa-info-circle"></i> Primary alert message
</div>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> Success alert message
</div>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i> Warning alert message
</div>
<div class="alert alert-danger">
    <i class="fas fa-times-circle"></i> Danger alert message
</div>
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> Info alert message
</div>
```

### Badges

```html
<span class="badge badge-primary">Primary</span>
<span class="badge badge-secondary">Secondary</span>
<span class="badge badge-success">Success</span>
<span class="badge badge-warning">Warning</span>
<span class="badge badge-danger">Danger</span>
<span class="badge badge-info">Info</span>
<span class="badge badge-light">Light</span>
<span class="badge badge-dark">Dark</span>
```

### Tables

```html
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>John Doe</td>
                <td>john@example.com</td>
                <td><span class="badge badge-success">Active</span></td>
                <td>
                    <button class="btn btn-sm btn-primary">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
```

### Modals

```html
<!-- Modal Trigger -->
<button class="btn btn-primary" onclick="document.getElementById('myModal').classList.add('show')">
    Open Modal
</button>

<!-- Modal -->
<div class="modal" id="myModal">
    <div class="modal-backdrop" onclick="document.getElementById('myModal').classList.remove('show')"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal Title</h5>
                <button class="btn-close" onclick="document.getElementById('myModal').classList.remove('show')">&times;</button>
            </div>
            <div class="modal-body">
                <p>Modal content goes here.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="document.getElementById('myModal').classList.remove('show')">Cancel</button>
                <button class="btn btn-primary" onclick="document.getElementById('myModal').classList.remove('show')">Confirm</button>
            </div>
        </div>
    </div>
</div>
```

### Status Indicators

```html
<span class="status-indicator status-in-progress">In Progress</span>
<span class="status-indicator status-accepted">Accepted</span>
<span class="status-indicator status-rejected">Rejected</span>
<span class="status-indicator status-waitlisted">Waitlisted</span>
```

## Utilities

### Spacing

#### Margin
```html
<div class="m-0">No margin</div>
<div class="m-1">Small margin</div>
<div class="m-2">Medium margin</div>
<div class="m-3">Large margin</div>
<div class="m-4">Extra large margin</div>
<div class="m-5">2X large margin</div>
```

#### Padding
```html
<div class="p-0">No padding</div>
<div class="p-1">Small padding</div>
<div class="p-2">Medium padding</div>
<div class="p-3">Large padding</div>
<div class="p-4">Extra large padding</div>
<div class="p-5">2X large padding</div>
```

### Display

```html
<div class="d-none">Hidden</div>
<div class="d-block">Block</div>
<div class="d-inline">Inline</div>
<div class="d-inline-block">Inline Block</div>
<div class="d-flex">Flex</div>
<div class="d-grid">Grid</div>
```

### Flexbox

```html
<div class="d-flex flex-row justify-content-start align-items-center">
    <div>Flex item 1</div>
    <div>Flex item 2</div>
</div>
```

### Text Alignment

```html
<p class="text-left">Left aligned</p>
<p class="text-center">Center aligned</p>
<p class="text-right">Right aligned</p>
```

### Borders

```html
<div class="border">Border all around</div>
<div class="border-top">Top border</div>
<div class="border-bottom">Bottom border</div>
<div class="border-left">Left border</div>
<div class="border-right">Right border</div>
<div class="border-0">No border</div>
```

### Border Radius

```html
<div class="rounded">Rounded corners</div>
<div class="rounded-sm">Small rounded corners</div>
<div class="rounded-lg">Large rounded corners</div>
<div class="rounded-xl">Extra large rounded corners</div>
<div class="rounded-full">Fully rounded</div>
```

### Shadows

```html
<div class="shadow-sm">Small shadow</div>
<div class="shadow">Medium shadow</div>
<div class="shadow-lg">Large shadow</div>
<div class="shadow-xl">Extra large shadow</div>
```

### Width and Height

```html
<div class="w-25">25% width</div>
<div class="w-50">50% width</div>
<div class="w-75">75% width</div>
<div class="w-100">100% width</div>
<div class="w-auto">Auto width</div>

<div class="h-25">25% height</div>
<div class="h-50">50% height</div>
<div class="h-75">75% height</div>
<div class="h-100">100% height</div>
<div class="h-auto">Auto height</div>
```

## Best Practices

### 1. Consistency
- Always use the design system components instead of creating custom styles
- Follow the established color palette and typography scale
- Maintain consistent spacing using the predefined spacing tokens

### 2. Accessibility
- Use semantic HTML elements
- Provide proper labels for form controls
- Ensure sufficient color contrast
- Include alt text for images
- Use proper heading hierarchy

### 3. Responsive Design
- Test components on different screen sizes
- Use responsive utility classes when needed
- Consider mobile-first approach

### 4. Performance
- Minimize custom CSS overrides
- Use the provided utility classes
- Optimize images and assets

### 5. Code Organization
- Group related components together
- Use meaningful class names
- Comment complex implementations
- Follow consistent indentation and formatting

## Browser Support

The design system supports all modern browsers:

- Chrome 60+
- Firefox 60+
- Safari 12+
- Edge 79+

## Contributing

### Adding New Components

1. Follow the existing naming conventions
2. Use CSS custom properties for styling
3. Include hover and focus states
4. Add responsive behavior
5. Update documentation
6. Test across browsers

### Modifying Existing Components

1. Ensure backward compatibility
2. Update all related documentation
3. Test existing implementations
4. Consider deprecation timeline for breaking changes

### Reporting Issues

When reporting issues, please include:
- Browser and version
- Steps to reproduce
- Expected vs actual behavior
- Screenshots if applicable

## Examples

### Complete Form Example

```html
<form class="card">
    <div class="card-header">
        <h5 class="card-title">Student Information</h5>
    </div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" placeholder="Enter your full name" required>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label class="form-label">Country</label>
            <select class="form-control form-select" required>
                <option value="">Select your country</option>
                <option value="us">United States</option>
                <option value="ca">Canada</option>
                <option value="uk">United Kingdom</option>
            </select>
        </div>
        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="terms">
                <label class="form-check-label" for="terms">
                    I agree to the terms and conditions
                </label>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
```

### Dashboard Layout Example

```html
<div class="dashboard-header">
    <h1 class="welcome-title">Welcome, John Doe</h1>
    <p class="welcome-subtitle">Here's your application overview</p>
</div>

<div class="info-cards-container">
    <div class="info-card">
        <h3><i class="fas fa-university"></i> Applications</h3>
        <div class="info-item">
            <span class="info-label">Total Applications</span>
            <span class="info-value">5</span>
        </div>
        <div class="info-item">
            <span class="info-label">Accepted</span>
            <span class="info-value">2</span>
        </div>
        <div class="info-item">
            <span class="info-label">Pending</span>
            <span class="info-value">3</span>
        </div>
    </div>
    
    <div class="info-card">
        <h3><i class="fas fa-calendar"></i> Upcoming Events</h3>
        <div class="info-item">
            <span class="info-label">Next Meeting</span>
            <span class="info-value">Tomorrow 2:00 PM</span>
        </div>
        <div class="info-item">
            <span class="info-label">Deadlines</span>
            <span class="info-value">3 this week</span>
        </div>
    </div>
</div>
```

This design system provides a solid foundation for building consistent, accessible, and beautiful user interfaces for the Youni student platform. By following these guidelines and using the provided components, you can ensure a cohesive user experience across all student-facing features.
