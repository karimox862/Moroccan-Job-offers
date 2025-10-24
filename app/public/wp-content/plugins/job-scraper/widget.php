<?php
/**
 * Job Search Widget
 * Add this to your theme's functions.php or create as a separate plugin
 */

class Job_Search_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'job_search_widget',
            'Job Search & Filter',
            array('description' => 'Search and filter job listings')
        );
    }
    
    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        // Get unique locations and organizations
        global $wpdb;
        
        $locations = $wpdb->get_col("
            SELECT DISTINCT meta_value 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = 'location' 
            AND meta_value != '' 
            ORDER BY meta_value ASC
        ");
        
        $organizations = $wpdb->get_col("
            SELECT DISTINCT meta_value 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = 'organization' 
            AND meta_value != '' 
            ORDER BY meta_value ASC
            LIMIT 50
        ");
        
        ?>
        <form method="get" action="<?php echo esc_url(get_post_type_archive_link('jobs')); ?>" class="job-search-form">
            
            <div class="form-group">
                <label for="job-keyword">Keywords</label>
                <input type="text" 
                       id="job-keyword" 
                       name="s" 
                       placeholder="Job title, keywords..."
                       value="<?php echo esc_attr(get_search_query()); ?>"
                       class="form-control">
            </div>
            
            <?php if (!empty($locations)): ?>
            <div class="form-group">
                <label for="job-location">Location</label>
                <select name="location" id="job-location" class="form-control">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo esc_attr($location); ?>" 
                                <?php selected(isset($_GET['location']) ? $_GET['location'] : '', $location); ?>>
                            <?php echo esc_html($location); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($organizations)): ?>
            <div class="form-group">
                <label for="job-org">Organization</label>
                <select name="organization" id="job-org" class="form-control">
                    <option value="">All Organizations</option>
                    <?php foreach ($organizations as $org): ?>
                        <option value="<?php echo esc_attr($org); ?>" 
                                <?php selected(isset($_GET['organization']) ? $_GET['organization'] : '', $org); ?>>
                            <?php echo esc_html($org); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <div class="form-group">
                <button type="submit" class="btn-search">
                    🔍 Search Jobs
                </button>
            </div>
            
        </form>
        
        <style>
        .job-search-form {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 13px;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0066cc;
        }
        
        .btn-search {
            width: 100%;
            padding: 12px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-search:hover {
            background: #0052a3;
        }
        </style>
        <?php
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Search Jobs';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">Title:</label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}

// Register the widget
add_action('widgets_init', function() {
    register_widget('Job_Search_Widget');
});

// Handle search filtering
add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('jobs')) {
        
        // Filter by location
        if (!empty($_GET['location'])) {
            $meta_query = $query->get('meta_query') ?: array();
            $meta_query[] = array(
                'key' => 'location',
                'value' => sanitize_text_field($_GET['location']),
                'compare' => '='
            );
            $query->set('meta_query', $meta_query);
        }
        
        // Filter by organization
        if (!empty($_GET['organization'])) {
            $meta_query = $query->get('meta_query') ?: array();
            $meta_query[] = array(
                'key' => 'organization',
                'value' => sanitize_text_field($_GET['organization']),
                'compare' => '='
            );
            $query->set('meta_query', $meta_query);
        }
        
        // Sort by date (newest first)
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');
    }
});