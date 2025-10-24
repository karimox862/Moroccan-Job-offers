<?php
/**
 * Jobs Filter Functionality
 * Add this code to your theme's functions.php file
 */

// Handle job filtering and sorting
add_action('pre_get_posts', 'filter_jobs_archive');

function filter_jobs_archive($query) {
    // Only modify the main query on the jobs archive page
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('jobs')) {
        
        // Initialize meta query array
        $meta_query = array('relation' => 'AND');
        
        // Filter by organization/administration
        if (!empty($_GET['organization'])) {
            $meta_query[] = array(
                'key' => 'administration',
                'value' => sanitize_text_field($_GET['organization']),
                'compare' => '='
            );
        }
        
        // Set meta query if we have filters
        if (count($meta_query) > 1) {
            $query->set('meta_query', $meta_query);
        }
        
        // Sorting
        if (!empty($_GET['orderby'])) {
            switch ($_GET['orderby']) {
                case 'title':
                    $query->set('orderby', 'title');
                    $query->set('order', 'ASC');
                    break;
                    
                case 'deadline':
                    $query->set('meta_key', 'deadline');
                    $query->set('orderby', 'meta_value');
                    $query->set('order', 'ASC');
                    break;
                    
                default: // date
                    $query->set('orderby', 'date');
                    $query->set('order', 'DESC');
            }
        } else {
            // Default sort by date (newest first)
            $query->set('orderby', 'date');
            $query->set('order', 'DESC');
        }
        
        // Set posts per page
        $query->set('posts_per_page', 12);
    }
}

// Add custom search to job title and content
add_filter('posts_search', 'extend_job_search', 10, 2);

function extend_job_search($search, $query) {
    global $wpdb;
    
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('jobs') && !empty($query->query_vars['s'])) {
        $search_term = $wpdb->esc_like($query->query_vars['s']);
        
        // Search in title, content, and meta fields
        $search = " AND (
            ({$wpdb->posts}.post_title LIKE '%{$search_term}%')
            OR ({$wpdb->posts}.post_content LIKE '%{$search_term}%')
            OR EXISTS (
                SELECT * FROM {$wpdb->postmeta} 
                WHERE {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
                AND (
                    ({$wpdb->postmeta}.meta_key = 'administration' AND {$wpdb->postmeta}.meta_value LIKE '%{$search_term}%')
                    OR ({$wpdb->postmeta}.meta_key = 'specialty' AND {$wpdb->postmeta}.meta_value LIKE '%{$search_term}%')
                    OR ({$wpdb->postmeta}.meta_key = 'grade' AND {$wpdb->postmeta}.meta_value LIKE '%{$search_term}%')
                    OR ({$wpdb->postmeta}.meta_key = 'concours_code' AND {$wpdb->postmeta}.meta_value LIKE '%{$search_term}%')
                )
            )
        ) ";
    }
    
    return $search;
}

// Prevent duplicate posts in search results
add_filter('posts_groupby', 'job_search_groupby', 10, 2);

function job_search_groupby($groupby, $query) {
    global $wpdb;
    
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('jobs') && !empty($query->query_vars['s'])) {
        $groupby = "{$wpdb->posts}.ID";
    }
    
    return $groupby;
}

// Register navigation menus
function register_my_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu'),
        'footer' => __('Footer Menu')
    ));
}
add_action('after_setup_theme', 'register_my_menus');

// Add theme support
add_theme_support('title-tag');
add_theme_support('post-thumbnails');

function enqueue_pdfjs() {
    if (is_singular('jobs')) {
        wp_enqueue_script(
            'pdfjs',
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js',
            array(),
            '3.11.174',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_pdfjs');