# Vue.js Admin Dashboard Plugin with Tailwind CSS

A WordPress plugin that demonstrates how to create a modern admin dashboard using Vue.js 3, Tailwind CSS, and ES6 imports with Vite build process.

## Features

- 🎯 **Vue.js 3 Integration** - Modern reactive frontend with Composition API
- 🎨 **Tailwind CSS** - Utility-first CSS framework for modern styling
- 🔒 **WordPress Security** - Proper nonce verification and sanitization
- 📊 **Dashboard Overview** - Stats cards and site information
- 🛠 **Build Tools** - Vite for fast development and optimized builds
- 🌐 **Localization Ready** - Internationalization support

## Quick Start

### 1. Install Dependencies

```bash
# Navigate to plugin directory
cd wp-content/plugins/vue-plugin

# Install npm dependencies
npm install
```

### 2. Build for Production (REQUIRED)

```bash
# Build for production (required for ES6 imports to work)
npm run build
```

**OR** use the provided build script:
- **Windows**: Double-click `build.bat`
- **Linux/Mac**: Run `./build.sh` (make executable first: `chmod +x build.sh`)

### 3. WordPress Setup

1. Upload the `vue-plugin` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to "Vue Dashboard" in the admin menu

## Development

### Building Assets

```bash
# Development build (with source maps)
npm run dev

# Production build (minified)
npm run build

# Watch mode (rebuild on file changes)
npm run watch
```

### File Structure

```
vue-plugin/
├── vue-plugin.php              # Main plugin file
├── package.json                # NPM dependencies and scripts
├── vite.config.js             # Vite build configuration
├── tailwind.config.js         # Tailwind CSS configuration
├── postcss.config.js          # PostCSS configuration
├── build.bat                  # Windows build script
├── build.sh                   # Linux/Mac build script
├── src/
│   ├── js/
│   │   ├── admin.js           # Vue.js entry point (ES6 imports)
│   │   └── app.vue            # Main Vue.js component
│   └── css/
│       └── style.css          # Tailwind CSS and custom styles
├── dist/                      # Built assets (generated)
└── README.md                  # This file
```

## Usage

### Accessing the Dashboard

1. Go to WordPress Admin → Vue Dashboard
2. The dashboard will load with Vue.js 3 and Tailwind CSS
3. You'll see a modern dashboard with stats cards and information

### Features Overview

- **Modern UI** - Clean, responsive design matching WordPress admin
- **Stats Cards** - Shows sample data in a card layout
- **Loading States** - Smooth loading animations
- **Tailwind CSS** - Utility-first styling with WordPress theme colors

## Code Quality & Standards

### PHP CodeSniffer (PHPCS) Setup

This plugin follows WordPress Coding Standards (WPCS) and uses PHP CodeSniffer for code quality checks.

#### Installation

```bash
# Install Composer dependencies (including PHPCS)
composer install

# Or install only dev dependencies
composer install --dev
```

**Note:** If you get "composer command not found" error, you have two options:

1. **Install Composer globally** (recommended):
   - Download from: https://getcomposer.org/download/
   - Or use: `php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"`

2. **Use the direct PHPCS scripts** (no Composer required):
   - Windows: `run-phpcs.bat test`
   - Linux/Mac: `./run-phpcs.sh test`

#### Available Commands

```bash
# Run PHPCS checks
composer run phpcs

# Auto-fix coding standards issues
composer run phpcbf

# Quick check (summary only)
composer run phpcs:check

# Full detailed report
composer run phpcs:full

# Strict check with additional rules
composer run phpcs:strict

# Check only text domain issues
composer run phpcs:textdomain

# Check only security issues
composer run phpcs:security

# Using npm scripts
npm run phpcs
npm run phpcbf
npm run lint
npm run lint:strict
npm run lint:textdomain

# Direct PHPCS (no Composer required)
# Windows
run-phpcs.bat test
run-phpcs.bat check
run-phpcs.bat textdomain

# Linux/Mac
./run-phpcs.sh test
./run-phpcs.sh check
./run-phpcs.sh textdomain
```

#### Configuration

- **`phpcs.xml`** - Main PHPCS configuration file
- **`.phpcsignore`** - Files and directories to exclude from checks
- **`.editorconfig`** - Editor configuration for consistent formatting

#### Standards Applied

- **WordPress-Core** - Core WordPress coding standards
- **WordPress-Docs** - Documentation standards  
- **WordPress-Extra** - Extra WordPress rules (includes text domain validation)
- **PHPCompatibility** - PHP version compatibility checks
- **PSR1 & PSR2** - PHP coding standards (in strict mode)

#### Text Domain Validation

The plugin now includes comprehensive text domain checking:

- **Missing Text Domain** - Ensures all `__()`, `_e()`, `esc_html__()` calls have text domains
- **Text Domain Mismatch** - Validates that the correct text domain (`vue-plugin`) is used
- **Non-singular String Literals** - Checks for proper pluralization handling
- **Missing Translator Comments** - Ensures proper documentation for translators

#### Security & Best Practices

Additional security checks include:
- **Escape Output** - Ensures proper escaping of output
- **Nonce Verification** - Validates nonce usage
- **Input Validation** - Checks for proper input sanitization
- **Database Security** - Validates prepared statements usage

#### GitHub Actions

Automated PHPCS checks run on:
- Push to `main` and `develop` branches
- Pull requests to `main` and `develop` branches

#### Troubleshooting

**Problem: "composer command not found"**
- **Solution 1:** Install Composer globally from https://getcomposer.org/download/
- **Solution 2:** Use the direct PHPCS scripts: `run-phpcs.bat test` (Windows) or `./run-phpcs.sh test` (Linux/Mac)

**Problem: "No output from PHPCS"**
- **Solution 1:** Check if vendor directory exists: `ls vendor/bin/`
- **Solution 2:** Run the test command: `run-phpcs.bat test`
- **Solution 3:** Check if there are PHP files to analyze

**Problem: "PHPCS standards not found"**
- **Solution:** Run `composer install` to install WordPress Coding Standards

## Technical Details

### WordPress Integration

#### Asset Enqueuing
- Automatically detects built assets in `dist/` directory
- Shows admin notice if built files don't exist
- Proper script and style enqueuing with WordPress

#### Security Features
- Nonce verification for AJAX requests
- Data sanitization and validation
- Proper capability checks

### Vue.js Features

#### Composition API
```vue
<script setup>
import { ref, onMounted } from 'vue'

// Reactive data
const message = ref('Hello from Vue.js!')
const loading = ref(true)

// Methods
const loadData = () => {
  setTimeout(() => {
    loading.value = false
  }, 1000)
}

// Lifecycle
onMounted(() => {
  loadData()
})
</script>
```

#### Tailwind CSS Integration
```vue
<template>
  <div class="vue-admin-dashboard">
    <div class="vue-card">
      <h1 class="text-3xl font-bold text-wp-gray-dark">
        {{ message }}
      </h1>
    </div>
  </div>
</template>
```

## Build Process

### Development
```bash
npm run dev
```
- Starts Vite dev server
- Hot module replacement
- Source maps for debugging

### Production
```bash
npm run build
```
- Minifies JavaScript and CSS
- Optimizes assets
- Generates production-ready files

### Watch Mode
```bash
npm run watch
```
- Watches for file changes
- Automatically rebuilds on changes
- Perfect for development

## Dependencies

### Production
- Vue.js 3.3.8
- WordPress 5.0+

### Development
- Vite 4.5.0
- Tailwind CSS 3.3.5
- PostCSS 8.4.31
- Autoprefixer 10.4.16

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Security Considerations

- All AJAX requests use nonce verification
- Data is sanitized before processing
- User capabilities are checked
- Direct file access is prevented

## Troubleshooting

### Build Issues
- Ensure Node.js 16+ is installed
- Run `npm install` to install dependencies
- Check `vite.config.js` for correct paths

### Vue.js Not Loading
- **IMPORTANT**: You must run `npm run build` before using the plugin
- Check browser console for errors
- Verify built assets exist in `dist/` directory
- Ensure script enqueue order is correct

### Styling Issues
- Ensure Tailwind CSS is built
- Check for theme conflicts
- Verify CSS specificity

### Common Errors

#### "Cannot use import statement outside a module"
- **Solution**: Run `npm run build` to create the built assets
- **Cause**: Plugin is trying to load source files with ES6 imports

#### "Identifier 'lr' has already been declared"
- **Solution**: Run `npm run build` to create the built assets
- **Cause**: Plugin is trying to load source files with ES6 imports

#### "Built assets not found" admin notice
- **Solution**: Run `npm run build` in the plugin directory
- **Cause**: Built files don't exist in the `dist/` directory

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This plugin is licensed under the GPL v2 or later.

## Support

For support, please create an issue in the plugin repository or contact the developer.

---

**Note**: This plugin demonstrates modern WordPress development practices. For production use, consider:
- Adding comprehensive error handling
- Implementing proper caching
- Adding unit tests
- Following WordPress coding standards more strictly
- Setting up CI/CD pipelines 