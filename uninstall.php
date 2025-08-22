<?php
/**
 * Uninstall Gutenberg Anchor Blocks
 *
 * @package Gutenberg_Anchor_Blocks
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up any plugin data if needed
// Note: This plugin doesn't store persistent data that needs cleanup
// Block attributes are stored in post content and will be removed automatically
// when posts are deleted or blocks are removed

// Remove any options if they exist
delete_option('gutenberg_anchor_blocks_version');

// Remove any transients if they exist
delete_transient('gab_plugin_data');

// Note: We don't delete post meta '_gab_anchor_urls' as it might be used by other plugins
// and users might want to preserve their data
