<?php
/**
 * Plugin Name: UAP Intelligence Filter
 * Description: Automatically filters RSS feeds for UAP-related content
 * Version: 1.0
 */

class UAP_Intelligence_Filter {
    
    private $uap_keywords = array(
        // Core UAP terms
        'uap', 'ufo', 'unidentified aerial phenomena', 'unidentified flying object',
        'aerial phenomena', 'unknown aircraft', 'anomalous aerial vehicle',
        
        // Official terms
        'aaro', 'all-domain anomaly resolution office', 'uap task force',
        'unidentified anomalous phenomena', 'unexplained aerial phenomena',
        
        // Technology terms
        'anti-gravity', 'advanced propulsion', 'unconventional flight',
        'trans-medium craft', 'unknown craft', 'unidentified craft',
        
        // Alien/ET terms
        'alien', 'extraterrestrial', 'alien life', 'extraterrestrial life',
        'martian life', 'close encounter', 'xenomorph',
        
        // Specific UAP studies
        'nasa uap study', 'pentagon uap', 'aaro report'
    );
    
    private $exclude_keywords = array(
        // No exclusions - we want all legitimate UAP/alien content
    );
    
    public function __construct() {
        // Hook ONLY into RSS feed item publishing - not manual posts
        add_action('publish_wprss_feed_item', array($this, 'filter_imported_post'), 10, 1);
        add_filter('the_content', array($this, 'highlight_uap_terms'));
        
        // Also hook into transition_post_status for RSS feed items ONLY
        add_action('transition_post_status', array($this, 'filter_on_status_change'), 10, 3);
    }
    
    public function filter_imported_post($post_id) {
        $post = get_post($post_id);
        
        // Only filter RSS imported posts - NOT manual posts
        if (!$post || $post->post_type !== 'wprss_feed_item' || wp_is_post_revision($post_id)) {
            return;
        }
        
        // Additional check: skip if this is not an RSS import (manual posts)
        if (!get_post_meta($post_id, '_wpra_url', true)) {
            return;
        }
        
        $content = $post->post_title . ' ' . $post->post_content;
        $content = strtolower($content);
        
        // Check for UAP keywords
        $has_uap_content = false;
        foreach ($this->uap_keywords as $keyword) {
            if (strpos($content, strtolower($keyword)) !== false) {
                $has_uap_content = true;
                break;
            }
        }
        
        // If no UAP content, trash the post  
        if (!$has_uap_content) {
            wp_update_post(array(
                'ID' => $post_id,
                'post_status' => 'trash'
            ));
            return;
        }
        
        // Add UAP category
        $uap_category = get_cat_ID('UAP Reports');
        if (!$uap_category) {
            $uap_category = wp_create_category('UAP Reports');
        }
        wp_set_post_categories($post_id, array($uap_category), true);
        
        // Add tags based on content
        $tags = array();
        if (strpos($content, 'nasa') !== false) $tags[] = 'NASA';
        if (strpos($content, 'pentagon') !== false || strpos($content, 'aaro') !== false) $tags[] = 'Pentagon';
        if (strpos($content, 'pilot') !== false) $tags[] = 'Pilot Sighting';
        if (strpos($content, 'radar') !== false) $tags[] = 'Radar Contact';
        if (strpos($content, 'congress') !== false) $tags[] = 'Congressional';
        
        if (!empty($tags)) {
            wp_set_post_tags($post_id, $tags, true);
        }
    }
    
    public function highlight_uap_terms($content) {
        // Highlight important UAP terms in content
        $highlight_terms = array('UAP', 'UFO', 'AARO', 'unidentified aerial phenomena');
        
        foreach ($highlight_terms as $term) {
            $content = str_ireplace($term, '<strong>' . $term . '</strong>', $content);
        }
        
        return $content;
    }
    
    public function filter_on_status_change($new_status, $old_status, $post) {
        // Only process when posts become published and are RSS feed items
        if ($new_status === 'publish' && $post->post_type === 'wprss_feed_item') {
            $this->filter_imported_post($post->ID);
        }
    }
}

// Initialize the filter
new UAP_Intelligence_Filter();