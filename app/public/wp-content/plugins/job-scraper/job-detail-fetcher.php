<?php
/**
 * Job Detail Fetcher - Fetches full job descriptions
 * Add this to your job-scraper plugin or create as separate file
 * Include this file in your main plugin: require_once 'job-detail-fetcher.php';
 */

class JobDetailFetcher {
    
    /**
     * Fetch full job details from a job URL
     */
    public static function fetch_job_details($url) {
        if (empty($url)) {
            return false;
        }
        
        $response = wp_remote_get($url, array(
            'timeout' => 30,
            'sslverify' => false,
            'headers' => array(
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            )
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $html = wp_remote_retrieve_body($response);
        
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();
        
        $xpath = new DOMXPath($dom);
        
        // Extract job details - adjust selectors based on actual site structure
        $details = array(
            'description' => self::extract_description($xpath),
            'requirements' => self::extract_requirements($xpath),
            'salary' => self::extract_salary($xpath),
            'contract_type' => self::extract_contract_type($xpath),
            'level' => self::extract_level($xpath),
            'category' => self::extract_category($xpath),
        );
        
        return $details;
    }
    
    private static function extract_description($xpath) {
        // Try multiple possible selectors
        $selectors = array(
            "//div[contains(@class, 'job-description')]",
            "//div[contains(@class, 'description')]",
            "//div[@id='description']",
            "//section[contains(@class, 'content')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return self::clean_html($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function extract_requirements($xpath) {
        $selectors = array(
            "//div[contains(@class, 'requirements')]",
            "//div[contains(@class, 'qualifications')]",
            "//ul[contains(@class, 'requirements')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return self::clean_html($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function extract_salary($xpath) {
        $selectors = array(
            "//span[contains(@class, 'salary')]",
            "//div[contains(@class, 'salary')]",
            "//*[contains(text(), 'Salaire') or contains(text(), 'salaire')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return trim($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function extract_contract_type($xpath) {
        $selectors = array(
            "//span[contains(@class, 'contract')]",
            "//div[contains(@class, 'contract-type')]",
            "//*[contains(text(), 'Contrat') or contains(text(), 'Type de contrat')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return trim($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function extract_level($xpath) {
        $selectors = array(
            "//span[contains(@class, 'level')]",
            "//div[contains(@class, 'experience')]",
            "//*[contains(text(), 'Niveau') or contains(text(), 'Expérience')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return trim($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function extract_category($xpath) {
        $selectors = array(
            "//span[contains(@class, 'category')]",
            "//a[contains(@class, 'category')]",
            "//*[contains(@class, 'sector')]"
        );
        
        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                return trim($nodes->item(0)->textContent);
            }
        }
        
        return '';
    }
    
    private static function clean_html($text) {
        // Remove extra whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        // Remove leading/trailing whitespace
        $text = trim($text);
        
        return $text;
    }
    
    /**
     * Update a job post with fetched details
     */
    public static function update_job_with_details($post_id) {
        $source_url = get_post_meta($post_id, 'source_url', true);
        
        if (empty($source_url)) {
            return false;
        }
        
        $details = self::fetch_job_details($source_url);
        
        if ($details && !empty($details['description'])) {
            // Update post content with description
            wp_update_post(array(
                'ID' => $post_id,
                'post_content' => wp_kses_post($details['description'])
            ));
            
            // Update custom fields
            if (!empty($details['requirements'])) {
                update_post_meta($post_id, 'requirements', sanitize_textarea_field($details['requirements']));
            }
            if (!empty($details['salary'])) {
                update_post_meta($post_id, 'salary', sanitize_text_field($details['salary']));
            }
            if (!empty($details['contract_type'])) {
                update_post_meta($post_id, 'contract_type', sanitize_text_field($details['contract_type']));
            }
            if (!empty($details['level'])) {
                update_post_meta($post_id, 'level', sanitize_text_field($details['level']));
            }
            if (!empty($details['category'])) {
                update_post_meta($post_id, 'category', sanitize_text_field($details['category']));
            }
            
            update_post_meta($post_id, 'details_fetched', true);
            
            return true;
        }
        
        return false;
    }
}

// Add AJAX action to manually fetch details for a job
add_action('wp_ajax_fetch_job_details', function() {
    check_ajax_referer('fetch_job_details', 'nonce');
    
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized');
    }
    
    $post_id = intval($_POST['post_id']);
    
    if (JobDetailFetcher::update_job_with_details($post_id)) {
        wp_send_json_success('Details fetched successfully');
    } else {
        wp_send_json_error('Failed to fetch details');
    }
});

// Add button to job edit screen
add_action('post_submitbox_misc_actions', function() {
    global $post;
    
    if ($post->post_type !== 'jobs') {
        return;
    }
    
    $source_url = get_post_meta($post->ID, 'source_url', true);
    $details_fetched = get_post_meta($post->ID, 'details_fetched', true);
    
    if (empty($source_url)) {
        return;
    }
    ?>
    <div class="misc-pub-section">
        <button type="button" 
                class="button button-secondary" 
                id="fetch-job-details"
                data-post-id="<?php echo esc_attr($post->ID); ?>"
                data-nonce="<?php echo wp_create_nonce('fetch_job_details'); ?>">
            <?php echo $details_fetched ? 'Re-fetch Job Details' : 'Fetch Job Details'; ?>
        </button>
        <span id="fetch-status"></span>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#fetch-job-details').on('click', function() {
            var btn = $(this);
            var postId = btn.data('post-id');
            var nonce = btn.data('nonce');
            var status = $('#fetch-status');
            
            btn.prop('disabled', true).text('Fetching...');
            status.text('');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'fetch_job_details',
                    post_id: postId,
                    nonce: nonce
                },
                success: function(response) {
                    if (response.success) {
                        status.html('<span style="color: green;">✓ ' + response.data + '</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        status.html('<span style="color: red;">✗ ' + response.data + '</span>');
                        btn.prop('disabled', false).text('Fetch Job Details');
                    }
                },
                error: function() {
                    status.html('<span style="color: red;">✗ Error occurred</span>');
                    btn.prop('disabled', false).text('Fetch Job Details');
                }
            });
        });
    });
    </script>
    <?php
});