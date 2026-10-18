# velocewp - WordPress Theme Boilerplate

A modern WordPress theme boilerplate that uses WHAT stack for building fast WordPress WordPress sites made and managed by [Dapo Obembe](https://www.dapoobembe.com). This lightweight, performance-focused WordPress boilerplate provides a solid foundation for custom WordPress theme development with WordPress, HTMX, Alpinejs and TailwindCSS.

## Who is VELOCEWP WordPress boilerplate for?

This WHAT stack WordPress boilerplate is for WordPress developers (users of WordPress who actually code) who are not fans of pagebuilders.

## Features

- WordPress (WP functions, APIs and all)
- HTMX to make AJAX call to the server
- HTMX page transitions merge WordPress head metadata and structured data
- Alpinejs for interactivity
- TailwindCSS integration for utility-first styling
- VITE for better bundling
- Advanced Custom Fields (ACF) or Secure Custom Fields (SCF) support and integration
- Supports Theme updates if you are using it for your clients
- SEO-friendly structure
- Security best practices
- Performance optimized
- Developer-friendly architecture
- Simple and straightforward build process

HTMX page responses include the page-specific `wp_head()` output, which updates the document title, SEO metadata, canonical/social tags, and structured data during navigation. SEO values must still be provided by WordPress or an SEO plugin for each page.

## Developer Documentation

- [Scroll reveal animations](docs/scroll-reveal.md): supported classes, markup examples, runtime behavior, and extension guidance for developers and coding agents.

## Requirements

- WordPress 6.3+
- PHP 7.4+
- Node.js 14+
- npm or yarn
- Secure Custom Fields/Advanced Custom Fields plugin
- Basic knowledge of PHP, JS, WordPress, TailwindCSS, Alpinejs, HTMX, and ACF

## Getting Started

### Installation

1. Clone the repository to your WordPress themes directory:

   ```bash
   cd wp-content/themes/
   git clone https://github.com/Dapo-Obembe/velocewp.git your-theme-name
   cd your-theme-name
   ```

2. Install dependencies:

   ```bash
   npm install
   ```

3. Install composer dependencies:

   ```bash
   composer install
   ```

4. Update `style.css` with your theme information:

   ```css
   /*
   Theme Name: Your Theme Name
   Theme URI: https://yourwebsite.com
   Author: Your Name
   Author URI: https://yourwebsite.com
   Description: Your theme description
   Version: 1.0.0
   License: GNU General Public License v2 or later
   License URI: http://www.gnu.org/licenses/gpl-2.0.html
   Text Domain: your-theme-name
   */
   ```

5. Ensure ACF PRO or Secured Custom Fields is installed and activated.

6. Activate the theme in the WordPress admin panel.

7. Go into the SCF/ACF and sync the fields to start with.

## WPCS and PHPCS Setup

If you want your code (for theme) to follow the WPCS (WordPress Coding standards):

1. Run `composer install`
2. Ensure you install and activate these extensions (php snifer by wongjn and phpcs by shevaua) installed
3. Then you can lint and fix via: `composer lint` and `composer fix`

4. create .vscode/settings.json in the root of your theme and paste the code below:
5. ```json
   {
     "phpcbf.enable": true,
     "phpcbf.documentFormattingProvider": true,
     "phpcbf.standard": "WordPress",
     "phpcbf.onsave": true,
     "phpcbf.executablePath": "vendor\\bin\\phpcbf.bat",

     "phpSniffer.autoDetect": true,
     "phpSniffer.executablesFolder": "vendor\\bin",
     "phpSniffer.standard": "WordPress",

     "[php]": {
       "editor.formatOnSave": true,
       "editor.defaultFormatter": "wongjn.php-sniffer"
     }
   }
   ```

````
6. Ensure you install these plugins: PHPCS by Shevaua and PHP Sniffer by wongjn
7. Edit your VSCODE Settings.json and paste this somewhere:
        "[php]": {
            "editor.defaultFormatter": "wongjn.php-sniffer"
        },
8. Restart your VSCODE and your WPC and PHPCS should be working.

## Development Workflow

### Development Mode

Start the development environment with:

```bash
npm run dev
````

and watch for changes.

### Production Build

Create a production-ready build with:

```bash
npm run build
```

This will:

- Minify and optimize all assets
- Purge unused TailwindCSS classes
- Generate production CSS and JS files in the dist/

## Theme Structure

```
your-theme-name/
|-- .vscode/                # settings for WPCS
|-- acf-blocks/             # Custom acf blocks you need (See the Note below this section)
|-- acf-json/               # Your ACF data stored here in JSON immediately you create them in the backend
├── dist/                   # Compiled assets (auto-generated)
│   ├── .vite/              # Contains the manifest.json
│   ├── assets/             # Contains the bundled scripts and styles
|   |-- icons/
├── inc/                    # PHP includes
│   ├── partials/           # Reusable functions for items like img, etc
│   ├── custom-functions/   # Custom functions that act independently of the theme templates
│   ├── turnstile/          # For CLoudflare recaptcha setup..for comment form
│   ├── htmx-routes/        # HTMX REST API Endpoints
│   ├── post-types/         # Register all your post types
│   ├── seo/                # For Schema, llms.txt and meta tags
│   ├── shortcodes/         # Shortcodes used in the theme
│   ├── filters/            # All filtering actions
│   ├── setup/              # Theme setup files
│   └── template-tags/      # Template tags
│   └── theme-updater-checker/      # For theme update. Leave as is.
├── assets/                 # Source files
│   ├── css/                # CSS source files
│   ├── js/                 # JavaScript source files
│   └── icons/              # SVG icons
│   └── fonts/              # Fonts
│   └── swiperjs/           # SwiperJs files
│   └── sprite.svg          # Sprite for your svg icons
├── templates/              # For page templates e.g home, about, contact, etc
├── template-parts/         # Template partials for modularization
│   ├── components/         # Component template parts.
│   ├── htmx/               # HTMX parts. Good for swapping
├── functions.php           # Theme functions
├── index.php               # Main template file/Blog Archive
├── front-page.php          # Home page (if you set static homepage)
├── header.php              # Header template
├── footer.php              # Footer template
├── sidebar.php             # Sidebar template. Useful for blog pages.
├── page.php                # Page template
├── single.php              # Single post template
├── archive.php             # Archive template
├── search.php              # Search template
├── 404.php                 # 404 template
├── style.css               # Theme metadata
├── composer.json           # Composer set up for WPCS
├── tailwind.config.js      # TailwindCSS configuration
├── vite.config.js          # Vite configuration
├── package.json            # NPM dependencies and scripts
├── package.js              # Helps you set up the files and folders that the theme needs
└── README.md               # This file
```

## ACF Block Usage

If you will be using acf blocks in your block editor,
it means you will need to structure that particular page or pages
to accommodate blocks. E.g, see the style of the index.php below that support using blocks.

```php
<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package VeloceWP
 */

get_header();
?>

		<?php
		if ( have_posts() ) {

			while ( have_posts() ) {
				the_post();

				the_content();
			}
		}
		?>

<?php
get_footer();

```

## Customization

### TailwindCSS Configuration

Customize TailwindCSS in the `tailwind.config.js` file: Using the latest Tailwind approach, may not be needed.

```js
module.exports = {
  content: [
    "./**/*.php", // Scan all PHP files
    "./assets/js/**/*.js", // Scan all JavaScript files
    "./assets/css/pages/**/*.css",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
};
```

NOTE: Tailwind V4 does not use this anymore but in case classes in your files are not compiled.

### Advanced Custom Fields Integration

This boilerplate is built with ACF support in mind and includes:

- ACF JSON for version control of field groups
- Helper functions for ACF fields in the `inc/acf/` directory
- Template parts that integrate with ACF flexible content fields
- Examples of ACF field usage in various components

Same thing whether its SCF or ACF.

#### ACF Field Setup

ACF Fields you create in the backend are auto-saved in the acf-json/.
Check the inc/acf/ for the acf setup function.

### WordPress Hooks

The theme uses WordPress hooks for extensibility. Check files in `inc/filters/` and `inc/setup/` for examples of how to use action and filter hooks.

## Best Practices To Follow

### PHP

- Follow WordPress PHP coding standards
- Use namespaced functions when possible
- Validate and sanitize user input
- Use WordPress' native functions for database queries

### TailwindCSS

- Use TailwindCSS utility classes instead of custom CSS when possible
- Create components for reusable UI elements
- Use responsive variants for mobile-first design
- Extract common patterns to custom components

### Advanced Custom Fields

- Store field groups in JSON for version control
- Use ACF flexible content for modular page building
- Create reusable field groups with the clone field
- Limit field visibility with conditional logic

### JavaScript

- Use modern ES6+ syntax
- Split code into modular components
- Use event delegation for better performance
- Avoid jQuery at all cost
- Use Alpinejs for interactivity

## Performance Optimization

- TailwindCSS is purged of unused classes in production
- CSS and JavaScript are minified for production
- Proper enqueuing of scripts and styles
- Optimized asset loading
- Efficient ACF field usage and queries

## Security Considerations

- All user input is sanitized
- Admin-ajax.php endpoints are nonce-protected
- Template files are protected against direct access
- No sensitive information in public-facing files
- Google reCAPTCHA integration for forms

## Theme Updates

This is handled by YahnisElsts's approach. Check the inc/theme-update-checker and inc/setup/update-checker.
If you want to do auto update for your clients from your server, consult me here: hello@dapoobembe.com

## Troubleshooting

### Common Issues

- **CSS not updating**: Clear browser cache or run `npm run build` again
- **PHP errors**: Check the WordPress debug log
- **Node errors**: Delete `node_modules` and run `npm install` again or install using GitBash (if on Windows)
- **ACF fields not showing**: Check if ACF Pro is activated and fields are properly registered

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is licensed under the GPL v2 or later.

## Credits

- Built by [Dapo Obembe]: https://www.dapoobembe.com
- TailwindCSS: https://tailwindcss.com
- HTMX: https://htmx.org
- ALPINEJS: https://alpinejs.dev
- WordPress: https://wordpress.org
- Secure Custom Fields: https://developer.wordpress.org/secure-custom-fields/

## Contact

For support or inquiries, please contact [hello@dapoobembe.com].
