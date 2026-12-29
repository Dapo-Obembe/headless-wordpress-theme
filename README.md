# Headless WordPress Theme

A lightweight, developer-friendly WordPress theme built exclusively for **Headless WordPress development**.

Designed to work with modern frontend frameworks such as [Nuxt.js](https://nuxt.com/) and [Next.js](https://nextjs.org/), this theme provides a clean WordPress backend foundation without frontend dependencies.

It works particularly well with [WordNuxt Boilerplate](https://github.com/Dapo-Obembe/nuxt-headless-wp).

---

## Why this theme?

Traditional WordPress themes combine content management and frontend presentation. In a headless architecture, these responsibilities are separated.

This theme focuses on the WordPress backend, allowing developers to manage content, custom fields, post types, media and other WordPress functionality while building the actual frontend independently.

**No frontend framework. No CSS framework. No bundler. Just WordPress and the tools you need.**

## Features

- **Security-focused:** Includes additional security hardening and reduces unnecessary public-facing WordPress information.
- **Performance optimizations:** Removes selected unnecessary WordPress output and frontend assets.
- **ACF/SCF integration:** Supports Advanced Custom Fields and Secure Custom Fields.
- **Local JSON:** Automatically saves ACF/SCF field groups to the `acf-json` directory for version control.
- **Custom Post Types:** A dedicated location for registering and managing custom post types.
- **Options Pages:** Support for managing global site settings.
- **WebP conversion:** Automatically converts uploaded images to WebP.
- **Developer-friendly structure:** Organised PHP includes for easier maintenance and extensibility.
- **WordPress Coding Standards:** Composer-based PHPCS and PHP Code Beautifier and Fixer configuration.

## Requirements

- WordPress 6.5+
- PHP 7.4+
- Composer
- Advanced Custom Fields or Secure Custom Fields
- Basic knowledge of PHP and WordPress

No Node.js, npm or frontend build tools are required.

---

## Getting Started

### 1. Installation

Navigate to your WordPress themes directory:

```bash
cd wp-content/themes/
```

Clone the repository:

```bash
git clone https://github.com/Dapo-Obembe/headless-wordpress-theme.git your-theme-name
```

Enter the theme directory:

```bash
cd your-theme-name
```

### 2. Install dependencies

Install the development dependencies using Composer:

```bash
composer install
```

### 3. Configure theme information

Open `style.css` and update the theme metadata to match your project.

```css
/*
Theme Name: Your Theme Name
Theme URI: https://yourwebsite.com
Author: Your Name
Author URI: https://yourwebsite.com
Description: A headless WordPress theme.
Version: 1.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: your-theme-name
*/
```

### 4. Install ACF or SCF

Install and activate either Secure Custom Fields or Advanced Custom Fields:

- Just search for them in the plugin repo

The theme includes integration for custom fields and local JSON synchronisation.

### 5. Activate the theme

From your WordPress dashboard:

1. Navigate to **Appearance → Themes**.
2. Activate your newly installed theme.
3. Navigate to your ACF/SCF field groups.
4. Synchronise available local JSON field groups where necessary.

Your headless WordPress backend is now ready for configuration.

---

## Theme Structure

The theme follows a modular structure, separating functionality into dedicated directories.

```text
your-theme-name/
├── .vscode/                 # VS Code development settings
├── acf-json/                # Local ACF/SCF field group JSON
├── inc/
│   ├── acf/                 # ACF/SCF integrations
│   │   ├── acf-function.php
│   │   ├── acf-performance.php
│   │   ├── options-pages.php
│   │   └── save-acf-json.php
│   ├── performance/         # Performance optimisations
│   ├── post-types/          # Custom post type registrations
│   │   └── project.php
│   └── setup/               # Theme setup and configuration
│       ├── menus.php
│       ├── script.php
│       ├── security.php
│       └── setup.php
├── .gitignore
├── .phpcs.xml
├── composer.json
├── footer.php
├── functions.php
├── header.php
├── index.php
├── README.md
├── screenshot.png
└── style.css
```

---

## Working with Custom Post Types

Custom Post Types are organised inside:

```text
inc/post-types/
```

To register a new post type:

1. Create a new PHP file inside `inc/post-types/`.
2. Register your Custom Post Type using WordPress' `register_post_type()` function.
3. Set `show_in_rest` to `true` if you intend to access the post type through the WordPress REST API.

Example:

```php
<?php
/**
 * Register project post type.
 *
 * @package YourTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function yourtheme_register_project_post_type() {
    register_post_type(
        'project',
        array(
            'labels' => array(
                'name'          => __( 'Projects', 'your-theme-name' ),
                'singular_name' => __( 'Project', 'your-theme-name' ),
            ),
            'public'       => true,
            'show_in_rest' => true,
            'has_archive'  => true,
            'supports'     => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt',
            ),
        )
    );
}
add_action( 'init', 'yourtheme_register_project_post_type' );
```

Make sure the new file is included in your theme's loading process.

You can then access the post type through the WordPress REST API:

```text
/wp-json/wp/v2/project
```

For more advanced API requirements, you can also integrate WPGraphQL.

---

## Navigation Menus

Menu registration is handled in:

```text
inc/setup/menus.php
```

To add another navigation menu:

1. Open `menus.php`.
2. Add the menu location using `register_nav_menus()`.
3. Assign a menu to the location through the WordPress dashboard.

Example:

```php
register_nav_menus(
    array(
        'header' => __( 'Header Navigation', 'your-theme-name' ),
        'footer'  => __( 'Footer Navigation', 'your-theme-name' ),
    )
);
```

Menus can then be retrieved and exposed to your frontend through a custom REST API endpoint or WPGraphQL as used in the [WordNuxt Boilerplate](https://github.com/Dapo-Obembe/nuxt-headless-wp).

---

## ACF / SCF Integration

This theme is designed to work with Advanced Custom Fields or Secure Custom Fields.

Included functionality covers:

- Local JSON field group storage.
- Automatic saving of field groups.
- Field group synchronisation.
- Options page integration.
- Additional ACF/SCF helper functionality.

### Local JSON

Field groups are stored inside:

```text
acf-json/
```

This makes it possible to:

- Track field group changes using Git.
- Share field configurations across environments.
- Maintain consistent field definitions between development and production.
- Restore field groups without manually recreating them.

When pulling changes from another environment, check the ACF/SCF administration area for available synchronisation updates.

### Adding custom fields

Create field groups through the WordPress dashboard.

For headless development, expose the necessary fields through the WPGraphQL with an appropriate integration as demonstrated in [WordNuxt Boilerplate](https://github.com/Dapo-Obembe/nuxt-headless-wp).

---

## Security

Security-related configurations are located in:

```text
inc/setup/security.php
```

The theme includes measures intended to reduce unnecessary WordPress information exposure and improve the security posture of a headless installation.

These measures are supplementary. They do not replace proper user permissions, strong authentication, HTTPS, regular updates, server hardening or appropriate REST API access controls.

Review the security requirements of your project before exposing WordPress endpoints publicly.

I recommend you don't publicly share your WordPress backend url. Its just for content.

---

## Performance

Performance-related functionality is organised inside:

```text
inc/performance/
```

Additional ACF-related optimisations are located in:

```text
inc/acf/acf-performance.php
```

## Coding Standards and Development

This project uses WordPress Coding Standards (WPCS) through PHP_CodeSniffer.

### Install development dependencies

```bash
composer install
```

### Check coding standards

```bash
composer lint
```

### Automatically fix coding standard issues

```bash
composer fix
```

### VS Code configuration

Install a PHP CodeSniffer / PHPCBF-compatible extension and configure your workspace in:

```text
.vscode/settings.json
```

Example configuration:

```json
{
  "phpcbf.enable": true,
  "phpcbf.documentFormattingProvider": true,
  "phpcbf.standard": "WordPress",
  "phpcbf.onsave": true,
  "phpSniffer.autoDetect": true,
  "phpSniffer.standard": "WordPress",
  "[php]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "wongjn.php-sniffer"
  }
}
```

The PHPCS and PHPCBF executables must be installed through Composer and available to VS Code. Adjust executable paths for your operating system if automatic detection does not work.

---

## Connecting Your Frontend

This theme is designed to serve as the WordPress backend for a separately developed frontend.

You can use any framework but I focused on Nuxtjs. See [WordNuxt Boilerplate](https://github.com/Dapo-Obembe/nuxt-headless-wp)

### WordPress GraphQL

If you prefer GraphQL, install and configure [WPGraphQL](https://www.wpgraphql.com/).

This allows your frontend to query WordPress content using GraphQL instead of the REST API.

---

## Best Practices

### PHP

- Follow WordPress Coding Standards.
- Escape output and sanitise input.
- Use WordPress native APIs where possible.
- Avoid unnecessary database queries.
- Keep functionality modular.
- Use proper capability checks for privileged operations.

### ACF / SCF

- Store field groups in local JSON.
- Use meaningful field names.
- Organise related fields into reusable groups.
- Expose only the fields required by your frontend.
- Keep sensitive information out of public API responses.

### Headless Architecture

- Keep frontend presentation in your chosen frontend framework.
- Avoid duplicating frontend functionality in WordPress.
- Use appropriate API authentication for protected operations.
- Configure CORS where your deployment architecture requires it.
- Use environment variables for frontend API configuration.
- Never expose sensitive WordPress credentials in frontend code.

---

## Contributing

Contributions, suggestions and improvements are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Make your changes.
4. Test your changes.
5. Submit a Pull Request.

Please keep contributions consistent with WordPress Coding Standards.

## License

This project is licensed under the GNU General Public License v2 or later.

See the [GPL v2 license](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html) for details.

## Credits

- **Author:** [Dapo Obembe](https://www.dapoobembe.com)
- **WordPress:** [wordpress.org](https://wordpress.org/)
- **Secure Custom Fields:** [Developer Documentation](https://developer.wordpress.org/secure-custom-fields/)
- **WPGraphQL:** [wpgraphql.com](https://www.wpgraphql.com/)

## Related Projects

### WordNuxt Boilerplate

A Nuxt.js starter for building headless WordPress websites.

[Explore WordNuxt Boilerplate](https://github.com/Dapo-Obembe/nuxt-headless-wp)

---

## Support

Found a problem or have a question?

- Open an issue on [GitHub](https://github.com/Dapo-Obembe/headless-wordpress-theme/issues).
- Get in touch: hello@dapoobembe.com.

If you find this project useful, consider giving it a ⭐ on GitHub.

**Happy headless WordPress development!!!**
