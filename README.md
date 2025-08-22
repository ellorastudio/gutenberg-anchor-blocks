# Gutenberg Anchor Blocks

A WordPress plugin that extends Gutenberg blocks to allow anchor tags as HTML elements with URL input fields and dynamic post linking for archive loops.

## Description

This plugin adds a "Turn block into link" toggle in the Gutenberg block inspector for Groups, Rows, Columns, and other container blocks. When enabled, it provides URL input fields and dynamic post URL options to make the entire block clickable.

## Features

- ✅ **Toggle Interface**: Clean "Turn block into link" toggle instead of dropdown
- ✅ **Manual URL Input**: Direct URL input field with validation
- ✅ **Dynamic Post URLs**: "Set to Post URL" toggle for archive loops
- ✅ **Target Window Options**: Same window, new window, parent frame, top frame
- ✅ **Visual Indicators**: Link icon and hover effects for anchor blocks in editor
- ✅ **Archive Loop Support**: Automatically links to current post in query loops
- ✅ **Security**: Nonce verification, capability checks, input sanitization
- ✅ **Responsive Design**: Works on all device sizes
- ✅ **Performance**: Efficient frontend rendering with PHP filters

## Installation

1. Upload the `gutenberg-anchor-blocks` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Start editing with Gutenberg and look for the "Link Settings" panel

## Usage

### Making a Block Clickable

1. **Select a block** (Group, Row, Column, etc.)
2. **Open the block settings** (right sidebar)
3. **Find "Link Settings"** panel
4. **Toggle "Turn block into link"** to ON
5. **Choose your linking method**:
   - **Manual URL**: Enter a specific URL
   - **Set to Post URL**: Automatically link to current post (for archives)
6. **Choose target window** (same window, new window, etc.)
7. **Save your post/page**

### Manual URL Linking

- Enter any valid URL (https://example.com)
- URL field is hidden when "Set to Post URL" is enabled
- Supports relative and absolute URLs

### Dynamic Post URL Linking

- Perfect for archive pages and query loops
- Each block automatically links to its corresponding post
- No manual URL entry required
- Works with any post type (posts, pages, products, etc.)

### Supported Block Types

- Core Group blocks
- Core Columns/Column blocks
- Core Row blocks
- Core Stack blocks
- Any block that supports HTML element changes

### Target Options

- **Same window** (`_self`) - Opens link in the same tab/window
- **New window** (`_blank`) - Opens link in a new tab/window with security attributes
- **Parent frame** (`_parent`) - Opens in parent frame (for iframes)
- **Top frame** (`_top`) - Opens in the topmost frame

## Use Cases

### Archive Pages
```html
<!-- Each product card automatically links to its product page -->
<a class="wp-block-group" href="/product/example-product/">
    <h2>Product Title</h2>
    <p>Product description...</p>
</a>
```

### Blog Lists
```html
<!-- Each blog post card links to its individual post -->
<a class="wp-block-group" href="/blog/my-blog-post/">
    <h3>Blog Post Title</h3>
    <p>Excerpt...</p>
</a>
```

### Manual Linking
```html
<!-- Custom URL for specific blocks -->
<a class="wp-block-group" href="https://external-site.com" target="_blank">
    <h2>External Link</h2>
    <p>Click to visit external site</p>
</a>
```

## Visual Indicators

- 🔗 Link icon appears on anchor blocks in the editor
- Hover effects highlight anchor blocks
- URL validation provides real-time feedback
- Clean, intuitive interface

## Technical Details

### File Structure

```
gutenberg-anchor-blocks/
├── gutenberg-anchor-blocks.php    # Main plugin file
├── assets/
│   ├── js/
│   │   └── gutenberg-anchor-blocks.js  # JavaScript functionality
│   └── css/
│       └── gutenberg-anchor-blocks.css # Styles
└── README.md                      # This file
```

### Hooks and Filters

- `blocks.registerBlockType` - Extends block attributes
- `editor.BlockEdit` - Adds inspector controls
- `render_block` - Frontend block modification
- `wp_ajax_save_anchor_url` - AJAX handler for saving URLs
- `wp_ajax_get_anchor_url` - AJAX handler for retrieving URLs

### Data Storage

Block attributes are stored directly in the block data:
- `tagName`: 'a' or 'div'
- `anchorUrl`: The URL to link to
- `anchorTarget`: Target window (_self, _blank, etc.)
- `usePostUrl`: Boolean for dynamic post linking

### Security Features

- **Nonce Verification**: All AJAX requests verified
- **Capability Checks**: Only users with `edit_posts` can modify links
- **Input Sanitization**: All user inputs properly sanitized
- **Output Escaping**: All dynamic content escaped
- **URL Validation**: Proper URL format validation
- **XSS Protection**: No direct HTML output of user input

## Browser Support

- Modern browsers with ES6+ support
- WordPress 5.0+ (Gutenberg editor)
- Responsive design for mobile devices
- Progressive enhancement

## Performance

- Efficient frontend rendering with PHP filters
- Minimal JavaScript footprint
- Optimized CSS with proper scoping
- Cache-friendly asset loading

## Changelog

### Version 1.0.0
- **Initial Release**
  - Toggle-based interface for link creation
  - Manual URL input with validation
  - Target window selection
  - Visual indicators in editor
  - Security improvements with nonce verification
  - Capability checks for user permissions
  - Dynamic post URL functionality for archive loops
  - Frontend rendering optimization
  - Comprehensive error handling

## Support

For support, feature requests, or bug reports, please contact:
- **Ellora Studio**: https://ellora.studio
- **Sathwik Prabhu**: https://sathwik.co

## License

GPL v2 or later

## Credits

**Developed by:**
- Ellora Studio (https://ellora.studio)
- Sathwik Prabhu (https://sathwik.co)

**Purpose:** Extending Gutenberg block functionality with secure, user-friendly anchor tag support for both manual and dynamic linking scenarios.
