<?php
/**
 * Plugin Name: Gutenberg Anchor Blocks - Clickable Groups, Columns, Rows, and Stacks
 * Plugin URI: https://ellora.studio
 * Description: Make any Gutenberg Group, Column, Row, or Stack block fully clickable by adding a link. Additionally, add dynamic post links for query loops.
 * Version: 1.0.0
 * Author: Ellora Studio, Sathwik Prabhu
 * Author URI: https://ellora.studio
 * License: GPL v2 or later
 * Text Domain: gutenberg-anchor-blocks
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main plugin class
 */
class Gutenberg_Anchor_Blocks {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_editor_assets'));
    }
    
    /**
     * Initialize the plugin
     */
    public function init() {
        // Register plugin hooks
        add_action('wp_ajax_save_anchor_url', array($this, 'save_anchor_url'));
        add_action('wp_ajax_get_anchor_url', array($this, 'get_anchor_url'));
        
        // Add filter to modify block content on frontend
        add_filter('render_block', array($this, 'modify_block_output'), 10, 2);
    }
    
    /**
     * Enqueue editor assets
     */
    public function enqueue_editor_assets() {
        // Check if we're in the block editor
        if (!function_exists('get_current_screen') || !get_current_screen() || !get_current_screen()->is_block_editor) {
            return;
        }
        
        // Get the correct file path
        $js_file = plugin_dir_path(__FILE__) . 'assets/js/gutenberg-anchor-blocks.js';
        $js_url = plugin_dir_url(__FILE__) . 'assets/js/gutenberg-anchor-blocks.js';
        
        // Check if file exists
        if (!file_exists($js_file)) {
            return;
        }
        
        wp_enqueue_script(
            'gutenberg-anchor-blocks',
            $js_url,
            array('wp-blocks', 'wp-dom-ready', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-hooks', 'wp-compose'),
            filemtime($js_file), // Use file modification time for cache busting
            true
        );
        
        // Get the correct CSS file path
        $css_file = plugin_dir_path(__FILE__) . 'assets/css/gutenberg-anchor-blocks.css';
        $css_url = plugin_dir_url(__FILE__) . 'assets/css/gutenberg-anchor-blocks.css';
        
        // Check if CSS file exists
        if (file_exists($css_file)) {
            wp_enqueue_style(
                'gutenberg-anchor-blocks',
                $css_url,
                array(),
                filemtime($css_file)
            );
        }
        
        // Localize script with AJAX URL
        wp_localize_script('gutenberg-anchor-blocks', 'gabAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gab_nonce')
        ));
        

    }
    
    /**
     * Save anchor URL via AJAX
     */
    public function save_anchor_url() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'gab_nonce')) {
            wp_die('Security check failed');
        }
        
        // Check user capabilities
        if (!current_user_can('edit_posts')) {
            wp_die('Insufficient permissions');
        }
        
        $post_id = intval($_POST['post_id']);
        $block_id = sanitize_text_field($_POST['block_id']);
        $url = esc_url_raw($_POST['url']);
        
        // Save the URL to post meta
        $anchor_urls = get_post_meta($post_id, '_gab_anchor_urls', true);
        if (!is_array($anchor_urls)) {
            $anchor_urls = array();
        }
        
        $anchor_urls[$block_id] = $url;
        update_post_meta($post_id, '_gab_anchor_urls', $anchor_urls);
        
        wp_send_json_success(array('message' => 'URL saved successfully'));
    }
    
    /**
     * Get anchor URL via AJAX
     */
    public function get_anchor_url() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'gab_nonce')) {
            wp_die('Security check failed');
        }
        
        // Check user capabilities
        if (!current_user_can('edit_posts')) {
            wp_die('Insufficient permissions');
        }
        
        $post_id = intval($_POST['post_id']);
        $block_id = sanitize_text_field($_POST['block_id']);
        
        // Get the URL from post meta
        $anchor_urls = get_post_meta($post_id, '_gab_anchor_urls', true);
        $url = isset($anchor_urls[$block_id]) ? $anchor_urls[$block_id] : '';
        
        wp_send_json_success(array('url' => $url));
    }
    
    /**
     * Modify block output on frontend to add anchor attributes
     */
    public function modify_block_output($block_content, $block) {
        // Only process if this is a target block type
        $target_blocks = array('core/group', 'core/columns', 'core/column', 'core/row', 'core/stack');
        
        if (!in_array($block['blockName'], $target_blocks)) {
            return $block_content;
        }
        
        // Check if this block has anchor attributes
        if (!isset($block['attrs']['tagName']) || $block['attrs']['tagName'] !== 'a') {
            return $block_content;
        }
        
        $anchor_url = isset($block['attrs']['anchorUrl']) ? $block['attrs']['anchorUrl'] : '';
        $anchor_target = isset($block['attrs']['anchorTarget']) ? $block['attrs']['anchorTarget'] : '_self';
        $use_post_url = isset($block['attrs']['usePostUrl']) ? $block['attrs']['usePostUrl'] : false;
        
        // If usePostUrl is enabled, get the current post URL
        if ($use_post_url) {
            $current_post = get_post();
            if ($current_post) {
                $anchor_url = get_permalink($current_post->ID);
            } else {
                return $block_content; // No post found, return original content
            }
        }
        
        if (empty($anchor_url)) {
            return $block_content;
        }
        
        // Add href and target attributes to the existing element
        $rel_attr = ($anchor_target === '_blank') ? ' rel="noopener noreferrer"' : '';
        $target_attr = ' target="' . esc_attr($anchor_target) . '"';
        $href_attr = ' href="' . esc_url($anchor_url) . '"';
        
        // Find the opening tag and add attributes (with improved security)
        $modified_content = preg_replace(
            '/<(\w+)([^>]*class="[^"]*wp-block-group[^"]*"[^>]*)>/i',
            '<$1$2' . $href_attr . $target_attr . $rel_attr . '>',
            $block_content
        );
        
        // If no replacement was made, return original content
        if ($modified_content === $block_content) {
            return $block_content;
        }
        
        return $modified_content;
    }
}

// Initialize the plugin
new Gutenberg_Anchor_Blocks();
