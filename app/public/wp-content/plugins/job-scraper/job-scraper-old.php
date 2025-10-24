<?php
/**
 * Plugin Name: Emploi Public Job Scraper
 * Description: Scrapes job offers from emploi-public.ma and publishes them to WordPress
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
require_once plugin_dir_path(__FILE__) . 'inspector.php';

require_once plugin_dir_path(__FILE__) . 'job-detail-fetcher.php';
class EmploiPublicScraper {
    // Include additional files
    
    private $source_url = 'https://www.emploi-public.ma/fr/';
    
    public function __construct() {
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register AJAX handlers
        add_action('wp_ajax_run_job_scraper', array($this, 'run_scraper_ajax'));
        
        // Register cron hook
        add_action('scrape_jobs_hook', array($this, 'scrape_and_import_jobs'));
    }
    
    // Add admin menu page
    public function add_admin_menu() {
        add_menu_page(
            'Job Scraper',
            'Job Scraper',
            'manage_options',
            'job-scraper',
            array($this, 'admin_page'),
            'dashicons-download',
            30
        );
    }
    
    // Admin page HTML
   // Fixed admin page with proper AJAX handling
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Emploi Public Job Scraper</h1>
            <p>Scrape and import job offers from emploi-public.ma</p>
            
            <div class="card">
                <h2>Manual Scraping</h2>
                <p>Click the button below to manually scrape jobs right now.</p>
                <button id="run-scraper" class="button button-primary">Run Scraper Now</button>
                <div id="scraper-status" style="margin-top: 20px;"></div>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h2>Automatic Scheduling</h2>
                <p>Current Schedule: 
                    <?php 
                    $timestamp = wp_next_scheduled('scrape_jobs_hook');
                    if ($timestamp) {
                        echo date('Y-m-d H:i:s', $timestamp);
                    } else {
                        echo 'Not scheduled';
                    }
                    ?>
                </p>
                <button id="schedule-scraper" class="button">Schedule Daily (2 AM)</button>
                <button id="unschedule-scraper" class="button">Remove Schedule</button>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h2>Settings</h2>
                <form method="post" action="options.php">
                    <?php
                    settings_fields('job_scraper_settings');
                    do_settings_sections('job-scraper');
                    ?>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Max Jobs Per Run</th>
                            <td>
                                <input type="number" name="job_scraper_max_jobs" 
                                       value="<?php echo esc_attr(get_option('job_scraper_max_jobs', 20)); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Skip Duplicates</th>
                            <td>
                                <input type="checkbox" name="job_scraper_skip_duplicates" 
                                       value="1" <?php checked(get_option('job_scraper_skip_duplicates', 1), 1); ?> />
                                <label>Don't import jobs that already exist</label>
                            </td>
                        </tr>
                    </table>
                    <?php submit_button(); ?>
                </form>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('#run-scraper').on('click', function() {
                var button = $(this);
                var status = $('#scraper-status');
                
                button.prop('disabled', true).text('Running...');
                status.html('<p style="color: #0073aa;">⏳ Scraping in progress...</p>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'run_job_scraper',
                        _ajax_nonce: '<?php echo wp_create_nonce('run_job_scraper'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            status.html('<div class="notice notice-success"><p>✅ ' + response.data.message + '</p></div>');
                        } else {
                            status.html('<div class="notice notice-error"><p>❌ ' + response.data.message + '</p></div>');
                        }
                        button.prop('disabled', false).text('Run Scraper Now');
                    },
                    error: function(xhr, status, error) {
                        status.html('<div class="notice notice-error"><p>❌ Error: ' + error + '</p></div>');
                        button.prop('disabled', false).text('Run Scraper Now');
                        console.log('AJAX Error:', xhr.responseText);
                    }
                });
            });
            
            $('#schedule-scraper').on('click', function() {
                $.post(ajaxurl, {
                    action: 'schedule_job_scraper',
                    _ajax_nonce: '<?php echo wp_create_nonce('schedule_job_scraper'); ?>'
                }, function(response) {
                    alert('✅ Scraper scheduled for daily execution at 2 AM');
                    location.reload();
                });
            });
            
            $('#unschedule-scraper').on('click', function() {
                $.post(ajaxurl, {
                    action: 'unschedule_job_scraper',
                    _ajax_nonce: '<?php echo wp_create_nonce('unschedule_job_scraper'); ?>'
                }, function(response) {
                    alert('✅ Schedule removed');
                    location.reload();
                });
            });
        });
        </script>
        <?php
    }
    
    // AJAX handler for manual scraping - FIXED VERSION
    public function run_scraper_ajax() {
        // Verify nonce
        check_ajax_referer('run_job_scraper', '_ajax_nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Unauthorized access'));
            return;
        }
        
        // Run the scraper
        $result = $this->scrape_and_import_jobs();
        
        if ($result['success']) {
            wp_send_json_success(array(
                'message' => $result['message']
            ));
        } else {
            wp_send_json_error(array(
                'message' => $result['message']
            ));
        }
    }
    
    // AJAX handler for manual scraping
    public function run_scraper_ajax() {
        check_ajax_referer('wp_ajax', false);
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Unauthorized'));
        }
        
        $result = $this->scrape_and_import_jobs();
        
        if ($result['success']) {
            wp_send_json_success(array(
                'message' => $result['message']
            ));
        } else {
            wp_send_json_error(array(
                'message' => $result['message']
            ));
        }
    }
    
    // Main scraping function
    public function scrape_and_import_jobs() {
        $max_jobs = get_option('job_scraper_max_jobs', 20);
        $skip_duplicates = get_option('job_scraper_skip_duplicates', 1);
        
        $imported = 0;
        $skipped = 0;
        $errors = 0;
        
        try {
            // Fetch the page
            $response = wp_remote_get($this->source_url, array(
                'timeout' => 30,
                'sslverify' => false
            ));
            
            if (is_wp_error($response)) {
                return array(
                    'success' => false,
                    'message' => 'Failed to fetch jobs: ' . $response->get_error_message()
                );
            }
            
            $html = wp_remote_retrieve_body($response);
            
            // Parse HTML using DOMDocument
            libxml_use_internal_errors(true);
            $dom = new DOMDocument();
            $dom->loadHTML($html);
            libxml_clear_errors();
            
            $xpath = new DOMXPath($dom);
            
            // You'll need to inspect the site to find the correct selectors
            // This is a template - adjust based on actual HTML structure
            $job_elements = $xpath->query("//div[contains(@class, 'job-listing')] | //article | //div[contains(@class, 'offer')]");
            
            foreach ($job_elements as $index => $job_element) {
                if ($imported >= $max_jobs) break;
                
                // Extract job data (adjust selectors based on actual site structure)
                $title = $this->extract_text($xpath, $job_element, ".//h2 | .//h3 | .//a[contains(@class, 'title')]");
                $organization = $this->extract_text($xpath, $job_element, ".//span[contains(@class, 'company')] | .//div[contains(@class, 'organization')]");
                $location = $this->extract_text($xpath, $job_element, ".//span[contains(@class, 'location')]");
                $deadline = $this->extract_text($xpath, $job_element, ".//span[contains(@class, 'deadline')] | .//time");
                $link = $this->extract_attribute($xpath, $job_element, ".//a", 'href');
                
                if (empty($title)) {
                    $errors++;
                    continue;
                }
                
                // Make link absolute if it's relative
                if (!empty($link) && strpos($link, 'http') !== 0) {
                    $link = rtrim($this->source_url, '/') . '/' . ltrim($link, '/');
                }
                
                // Check for duplicates
                if ($skip_duplicates && $this->job_exists($title, $link)) {
                    $skipped++;
                    continue;
                }
                
                // Create job post
                $post_id = wp_insert_post(array(
                    'post_title' => sanitize_text_field($title),
                    'post_type' => 'jobs',
                    'post_status' => 'publish',
                    'post_content' => '',
                ));
                
                if ($post_id && !is_wp_error($post_id)) {
                    // Save custom fields
                    update_post_meta($post_id, 'organization', sanitize_text_field($organization));
                    update_post_meta($post_id, 'location', sanitize_text_field($location));
                    update_post_meta($post_id, 'deadline', sanitize_text_field($deadline));
                    update_post_meta($post_id, 'source_url', esc_url($link));
                    update_post_meta($post_id, 'scraped_date', current_time('mysql'));
                    
                    $imported++;
                } else {
                    $errors++;
                }
            }
            
            return array(
                'success' => true,
                'message' => "Imported: $imported jobs, Skipped: $skipped duplicates, Errors: $errors"
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    // Helper function to extract text from XPath
    private function extract_text($xpath, $context, $query) {
        $nodes = $xpath->query($query, $context);
        if ($nodes->length > 0) {
            return trim($nodes->item(0)->textContent);
        }
        return '';
    }
    
    // Helper function to extract attribute from XPath
    private function extract_attribute($xpath, $context, $query, $attribute) {
        $nodes = $xpath->query($query, $context);
        if ($nodes->length > 0) {
            return $nodes->item(0)->getAttribute($attribute);
        }
        return '';
    }
    
    // Check if job already exists
    private function job_exists($title, $url) {
        $existing = get_posts(array(
            'post_type' => 'jobs',
            'title' => $title,
            'posts_per_page' => 1,
            'post_status' => 'any'
        ));
        
        if (!empty($existing)) {
            return true;
        }
        
        // Also check by URL
        if (!empty($url)) {
            $existing = get_posts(array(
                'post_type' => 'jobs',
                'meta_query' => array(
                    array(
                        'key' => 'source_url',
                        'value' => $url,
                        'compare' => '='
                    )
                ),
                'posts_per_page' => 1,
                'post_status' => 'any'
            ));
            
            if (!empty($existing)) {
                return true;
            }
        }
        
        return false;
    }
}

// Initialize the plugin
new EmploiPublicScraper();

// Register settings
add_action('admin_init', function() {
    register_setting('job_scraper_settings', 'job_scraper_max_jobs');
    register_setting('job_scraper_settings', 'job_scraper_skip_duplicates');
});

// Scheduling functions
add_action('wp_ajax_schedule_job_scraper', function() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    if (!wp_next_scheduled('scrape_jobs_hook')) {
        wp_schedule_event(strtotime('tomorrow 2:00 AM'), 'daily', 'scrape_jobs_hook');
    }
    
    wp_send_json_success();
});

add_action('wp_ajax_unschedule_job_scraper', function() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    $timestamp = wp_next_scheduled('scrape_jobs_hook');
    if ($timestamp) {
        wp_unschedule_event($timestamp, 'scrape_jobs_hook');
    }
    
    wp_send_json_success();
});

// Activation hook
register_activation_hook(__FILE__, function() {
    // Schedule the cron job on activation
    if (!wp_next_scheduled('scrape_jobs_hook')) {
        wp_schedule_event(time(), 'daily', 'scrape_jobs_hook');
    }
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    // Clear the scheduled event
    $timestamp = wp_next_scheduled('scrape_jobs_hook');
    if ($timestamp) {
        wp_unschedule_event($timestamp, 'scrape_jobs_hook');
    }
});