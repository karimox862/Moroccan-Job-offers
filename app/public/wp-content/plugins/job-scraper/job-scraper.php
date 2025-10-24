<?php
/**
 * Plugin Name: Emploi Public Job Scraper - Final Version
 * Description: Complete working scraper for emploi-public.ma with accurate selectors
 * Version: 3.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

class EmploiPublicScraper {
    
    private $base_url = 'https://www.emploi-public.ma';
    private $listing_url = 'https://www.emploi-public.ma/fr/';
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_ajax_run_job_scraper', array($this, 'run_scraper_ajax'));
        add_action('wp_ajax_import_single_job', array($this, 'import_single_job_ajax'));
        add_action('scrape_jobs_hook', array($this, 'scrape_and_import_jobs'));
    }
    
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
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>🇲🇦 Emploi Public Job Scraper</h1>
            
            <?php if (!post_type_exists('jobs')): ?>
                <div class="notice notice-error">
                    <p><strong>⚠️ WARNING:</strong> Jobs post type not found! Please create it using CPT UI plugin.</p>
                </div>
            <?php endif; ?>
            
            <!-- SINGLE JOB IMPORT -->
            <div class="card" style="padding: 25px; background: white; margin: 20px 0; max-width: 900px; border-left: 4px solid #2271b1;">
                <h2>📎 Import Single Job URL</h2>
                <p>Paste a job detail page URL to import with all information.</p>
                <p><strong>Example:</strong> <code style="font-size: 11px;">https://www.emploi-public.ma/fr/concours/details/c71931d3-9ece-4a11-bc13-242749fa0239</code></p>
                
                <div style="margin: 20px 0;">
                    <input type="url" 
                           id="single-job-url" 
                           class="regular-text" 
                           placeholder="https://www.emploi-public.ma/fr/concours/details/..."
                           style="width: 100%; max-width: 600px; padding: 10px; font-size: 14px;">
                </div>
                
                <button id="import-single-job" class="button button-primary button-hero">
                    📥 Import This Job
                </button>
                
                <div id="single-job-status" style="margin-top: 20px;"></div>
            </div>
            
            <!-- BULK IMPORT -->
            <div class="card" style="padding: 25px; background: white; margin: 20px 0; max-width: 900px; border-left: 4px solid #0073aa;">
                <h2>📋 Bulk Import from Listing Page</h2>
                <p>Scrape multiple jobs from the main listing page.</p>
                
                <div style="margin: 15px 0;">
                    <label><strong>Listing URL:</strong></label>
                    <input type="url" 
                           id="listing-url" 
                           class="regular-text" 
                           value="<?php echo esc_attr($this->listing_url); ?>"
                           style="width: 100%; max-width: 600px; padding: 10px; margin-top: 5px;">
                </div>
                
                <button id="run-scraper" class="button button-primary button-hero">
                    ▶️ Run Bulk Scraper
                </button>
                
                <div id="scraper-status" style="margin-top: 20px;"></div>
            </div>
            
            <!-- SETTINGS -->
            <div class="card" style="padding: 25px; background: white; margin: 20px 0; max-width: 900px;">
                <h2>⚙️ Settings</h2>
                <form method="post" action="options.php">
                    <?php settings_fields('job_scraper_settings'); ?>
                    <table class="form-table">
                        <tr>
                            <th>Max Jobs Per Run</th>
                            <td>
                                <input type="number" name="job_scraper_max_jobs" 
                                       value="<?php echo esc_attr(get_option('job_scraper_max_jobs', 10)); ?>" 
                                       min="1" max="100" style="width: 80px;" />
                                <p class="description">Number of jobs to import from listing page</p>
                            </td>
                        </tr>
                        <tr>
                            <th>Skip Duplicates</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="job_scraper_skip_duplicates" 
                                           value="1" <?php checked(get_option('job_scraper_skip_duplicates', 1), 1); ?> />
                                    Don't import jobs that already exist
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th>Fetch Full Details</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="job_scraper_fetch_details" 
                                           value="1" <?php checked(get_option('job_scraper_fetch_details', 1), 1); ?> />
                                    Fetch complete details from each job page (slower but complete)
                                </label>
                            </td>
                        </tr>
                    </table>
                    <?php submit_button(); ?>
                </form>
            </div>
            
            <!-- SYSTEM INFO -->
            <div class="card" style="padding: 20px; background: #f0f6fc; margin: 20px 0; max-width: 900px;">
                <h2>ℹ️ System Info</h2>
                <table class="widefat" style="background: white;">
                    <tr>
                        <td><strong>Jobs Post Type:</strong></td>
                        <td><?php echo post_type_exists('jobs') ? '✅ Exists' : '❌ Not Found'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Jobs:</strong></td>
                        <td><?php echo wp_count_posts('jobs')->publish ?? 0; ?></td>
                    </tr>
                    <tr>
                        <td><strong>ACF Plugin:</strong></td>
                        <td><?php echo class_exists('ACF') ? '✅ Installed' : '⚠️ Recommended for custom fields'; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            // SINGLE JOB IMPORT
            $('#import-single-job').on('click', function() {
                var btn = $(this);
                var status = $('#single-job-status');
                var url = $('#single-job-url').val().trim();
                
                if (!url) {
                    status.html('<div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;">❌ Please enter a job URL</div>');
                    return;
                }
                
                btn.prop('disabled', true).html('⏳ Importing...');
                status.html('<div style="padding: 15px; background: #e7f3ff; border-left: 4px solid #0073aa;">⏳ Fetching job details... Please wait 10-20 seconds.</div>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    timeout: 60000,
                    data: {
                        action: 'import_single_job',
                        job_url: url,
                        _ajax_nonce: '<?php echo wp_create_nonce('import_single_job'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            status.html('<div style="padding: 20px; background: #d4edda; border-left: 4px solid #28a745;">' +
                                '<strong>✅ Success!</strong><br>' + 
                                response.data.message + '<br><br>' +
                                '<strong>Imported Data:</strong><br>' +
                                '<ul style="margin: 10px 0; padding-left: 20px;">' +
                                (response.data.data.title ? '<li><strong>Title:</strong> ' + response.data.data.title + '</li>' : '') +
                                (response.data.data.administration ? '<li><strong>Administration:</strong> ' + response.data.data.administration + '</li>' : '') +
                                (response.data.data.specialty ? '<li><strong>Specialty:</strong> ' + response.data.data.specialty + '</li>' : '') +
                                (response.data.data.positions ? '<li><strong>Positions:</strong> ' + response.data.data.positions + '</li>' : '') +
                                (response.data.data.deadline ? '<li><strong>Deadline:</strong> ' + response.data.data.deadline + '</li>' : '') +
                                '</ul>' +
                                '<a href="' + response.data.edit_url + '" class="button button-primary" target="_blank">Edit Job</a> ' +
                                '<a href="' + response.data.view_url + '" class="button" target="_blank">View Job</a>' +
                                '</div>');
                            $('#single-job-url').val('');
                        } else {
                            status.html('<div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;"><strong>❌ Error</strong><br>' + response.data.message + '</div>');
                        }
                        btn.prop('disabled', false).html('📥 Import This Job');
                    },
                    error: function(xhr, status, error) {
                        status.html('<div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;"><strong>❌ Error</strong><br>' + error + '</div>');
                        btn.prop('disabled', false).html('📥 Import This Job');
                    }
                });
            });
            
            // BULK SCRAPER
            $('#run-scraper').on('click', function() {
                var btn = $(this);
                var status = $('#scraper-status');
                
                btn.prop('disabled', true).html('⏳ Running...');
                status.html('<div style="padding: 15px; background: #e7f3ff; border-left: 4px solid #0073aa;">⏳ Scraping jobs... This may take 2-3 minutes.</div>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    timeout: 180000,
                    data: {
                        action: 'run_job_scraper',
                        _ajax_nonce: '<?php echo wp_create_nonce('run_job_scraper'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            status.html('<div style="padding: 15px; background: #d4edda; border-left: 4px solid #28a745;"><strong>✅ Success!</strong><br>' + response.data.message + '</div>');
                        } else {
                            status.html('<div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;"><strong>❌ Error</strong><br>' + response.data.message + '</div>');
                        }
                        btn.prop('disabled', false).html('▶️ Run Bulk Scraper');
                    },
                    error: function(xhr, status, error) {
                        status.html('<div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;"><strong>❌ Error</strong><br>' + error + '</div>');
                        btn.prop('disabled', false).html('▶️ Run Bulk Scraper');
                    }
                });
            });
        });
        </script>
        <?php
    }
    
    // AJAX: Import single job
    public function import_single_job_ajax() {
        if (!check_ajax_referer('import_single_job', '_ajax_nonce', false)) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        if (!post_type_exists('jobs')) {
            wp_send_json_error(array('message' => 'Jobs post type not found! Create it first.'));
        }
        
        $job_url = isset($_POST['job_url']) ? esc_url_raw($_POST['job_url']) : '';
        
        if (empty($job_url)) {
            wp_send_json_error(array('message' => 'No URL provided'));
        }
        
        $result = $this->import_job_from_url($job_url);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
    
    // Import job from URL
public function import_job_from_url($url) {
    error_log('=== Importing job from: ' . $url);
    
    try {
        // Check duplicates
        if (get_option('job_scraper_skip_duplicates', 1)) {
            $existing = get_posts(array(
                'post_type' => 'jobs',
                'meta_query' => array(array(
                    'key' => 'source_url',
                    'value' => $url,
                    'compare' => '='
                )),
                'posts_per_page' => 1
            ));
            
            if (!empty($existing)) {
                return array(
                    'success' => false,
                    'message' => 'This job already exists in your database.'
                );
            }
        }
        
        // Fetch page
        $response = wp_remote_get($url, array(
            'timeout' => 30,
            'sslverify' => false,
            'headers' => array(
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            )
        ));
        
        if (is_wp_error($response)) {
            return array(
                'success' => false,
                'message' => 'Failed to fetch: ' . $response->get_error_message()
            );
        }
        
        $html = wp_remote_retrieve_body($response);
        
        if (strlen($html) < 100) {
            return array('success' => false, 'message' => 'Empty response');
        }
        
        // Parse HTML
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
        @$dom->loadHTML($html);
        libxml_clear_errors();
        
        $xpath = new DOMXPath($dom);
        
        // Extract job data
        $job_data = $this->extract_job_details($xpath);
        
        error_log('Extracted data: ' . print_r($job_data, true));
        
        if (empty($job_data['title'])) {
            return array(
                'success' => false,
                'message' => 'Could not extract job title.'
            );
        }
        
        // Create post with FULL HTML description
        $post_id = wp_insert_post(array(
            'post_title' => sanitize_text_field($job_data['title']),
            'post_type' => 'jobs',
            'post_status' => 'publish',
            'post_content' => $job_data['description_html'] // Full formatted description
        ));
        
        if (!$post_id || is_wp_error($post_id)) {
            return array('success' => false, 'message' => 'Failed to create post');
        }
        
        // Save ALL meta fields
        $meta_fields = array(
            'administration', 'specialty', 'grade', 'positions', 
            'recruitment_type', 'application_method', 'application_website',
            'concours_code', 'deadline', 'exam_date', 'publication_date', 
            'download_link'
        );
        
        foreach ($meta_fields as $field) {
            if (!empty($job_data[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($job_data[$field]));
            }
        }
        
        update_post_meta($post_id, 'source_url', esc_url($url));
        update_post_meta($post_id, 'scraped_date', current_time('mysql'));
        
        // Backward compatibility
        update_post_meta($post_id, 'organization', sanitize_text_field($job_data['administration']));
        update_post_meta($post_id, 'location', 'Maroc');
        
        error_log('✅ Created job ID: ' . $post_id);
        
        return array(
            'success' => true,
            'message' => 'Job imported successfully with all details!',
            'post_id' => $post_id,
            'edit_url' => admin_url('post.php?post=' . $post_id . '&action=edit'),
            'view_url' => get_permalink($post_id),
            'data' => array(
                'title' => $job_data['title'],
                'administration' => $job_data['administration'],
                'specialty' => $job_data['specialty'],
                'grade' => $job_data['grade'],
                'positions' => $job_data['positions'],
                'recruitment_type' => $job_data['recruitment_type'],
                'application_method' => $job_data['application_method'],
                'application_website' => $job_data['application_website'],
                'concours_code' => $job_data['concours_code'],
                'deadline' => $job_data['deadline'],
                'exam_date' => $job_data['exam_date'],
                'publication_date' => $job_data['publication_date'],
                'download_link' => $job_data['download_link']
            )
        );
        
    } catch (Exception $e) {
        error_log('Exception: ' . $e->getMessage());
        return array('success' => false, 'message' => 'Error: ' . $e->getMessage());
    }
}
    // Extract job details with ACCURATE selectors
  // Replace the extract_job_details() function with this SMART version:

// Replace the extract_job_details() function with this ACCURATE version:

// 1. Enhanced extract_job_details() function
private function extract_job_details($xpath) {
    $data = array(
        'title' => '',
        'administration' => '',
        'specialty' => '',
        'grade' => '',
        'positions' => '',
        'recruitment_type' => '',
        'application_method' => '',
        'application_website' => '',
        'concours_code' => '',
        'deadline' => '',
        'exam_date' => '',
        'publication_date' => '',
        'download_link' => '',
        'description_html' => '' // Full description with formatting
    );
    
    // ===== TITLE =====
    $data['title'] = $this->extract($xpath, null, "//h1");
    
    // ===== ADMINISTRATION + DATES (from h3.h4 elements) =====
    $h3_elements = $xpath->query("//h3[@class='h4']");
    
    if ($h3_elements && $h3_elements->length > 0) {
        foreach ($h3_elements as $h3) {
            $span = $xpath->query(".//span", $h3);
            if ($span && $span->length > 0) {
                $label = trim($span->item(0)->textContent);
                $full_text = trim($h3->textContent);
                $value = str_replace($label, '', $full_text);
                $value = trim($value);
                
                if (stripos($label, 'Administration') !== false) {
                    $data['administration'] = $value;
                } elseif (stripos($label, 'Délai') !== false || stripos($label, 'candidatures') !== false) {
                    $data['deadline'] = $value;
                } elseif (stripos($label, 'Date du concours') !== false) {
                    $data['exam_date'] = $value;
                } elseif (stripos($label, 'Date de publication') !== false) {
                    $data['publication_date'] = $value;
                }
            }
        }
    }
    
    // ===== ALL FIELDS FROM <li> ELEMENTS =====
    $li_elements = $xpath->query("//ul/li");
    
    if ($li_elements && $li_elements->length > 0) {
        foreach ($li_elements as $li) {
            $span = $xpath->query(".//span", $li);
            $strong = $xpath->query(".//strong", $li);
            
            if ($span && $span->length > 0 && $strong && $strong->length > 0) {
                $label = trim($span->item(0)->textContent);
                $label = rtrim($label, ' :');
                
                // Check if strong contains a link
                $link = $xpath->query(".//a", $strong->item(0));
                if ($link && $link->length > 0) {
                    $value = $link->item(0)->getAttribute('href');
                } else {
                    $value = trim($strong->item(0)->textContent);
                }
                
                // Map ALL fields
                if (stripos($label, 'Spécialité') !== false) {
                    $data['specialty'] = $value;
                } elseif (stripos($label, 'Grade') !== false) {
                    $data['grade'] = $value;
                } elseif (stripos($label, 'Nombre de postes') !== false) {
                    $data['positions'] = $value;
                } elseif (stripos($label, 'Type de recrutement') !== false) {
                    $data['recruitment_type'] = $value;
                } elseif (stripos($label, 'Type de dépôt') !== false) {
                    $data['application_method'] = $value;
                } elseif (stripos($label, 'Site de dépôt') !== false || stripos($label, 'Site') !== false) {
                    $data['application_website'] = $value;
                } elseif (stripos($label, 'Code') !== false) {
                    $data['concours_code'] = $value;
                }
            }
        }
    }
    
    // ===== DOWNLOAD LINK =====
    $download = $xpath->query("//a[contains(@href, '/download/') or contains(text(), 'Arrêté')]");
    if ($download && $download->length > 0) {
        $data['download_link'] = $download->item(0)->getAttribute('href');
        
        // Make absolute URL if relative
        if (!empty($data['download_link']) && strpos($data['download_link'], 'http') !== 0) {
            $data['download_link'] = 'https://www.emploi-public.ma' . $data['download_link'];
        }
    }
    
    // ===== BUILD FORMATTED DESCRIPTION HTML =====
    $description_parts = array();
    
    $description_parts[] = '<div class="job-details">';
    $description_parts[] = '<h2>Détail de l\'annonce</h2>';
    
    if (!empty($data['administration'])) {
        $description_parts[] = '<p><strong>Administration qui recrute:</strong><br>' . esc_html($data['administration']) . '</p>';
    }
    if (!empty($data['deadline'])) {
        $description_parts[] = '<p><strong>Délai de dépôt des candidatures:</strong><br>' . esc_html($data['deadline']) . '</p>';
    }
    if (!empty($data['exam_date'])) {
        $description_parts[] = '<p><strong>Date du concours:</strong><br>' . esc_html($data['exam_date']) . '</p>';
    }
    if (!empty($data['publication_date'])) {
        $description_parts[] = '<p><strong>Date de publication:</strong><br>' . esc_html($data['publication_date']) . '</p>';
    }
    
    $description_parts[] = '<h2>Description</h2>';
    $description_parts[] = '<ul class="job-description-list">';
    
    if (!empty($data['specialty'])) {
        $description_parts[] = '<li><strong>Spécialité:</strong> ' . esc_html($data['specialty']) . '</li>';
    }
    if (!empty($data['grade'])) {
        $description_parts[] = '<li><strong>Grade:</strong> ' . esc_html($data['grade']) . '</li>';
    }
    if (!empty($data['positions'])) {
        $description_parts[] = '<li><strong>Nombre de postes:</strong> ' . esc_html($data['positions']) . '</li>';
    }
    if (!empty($data['recruitment_type'])) {
        $description_parts[] = '<li><strong>Type de recrutement:</strong> ' . esc_html($data['recruitment_type']) . '</li>';
    }
    if (!empty($data['application_method'])) {
        $description_parts[] = '<li><strong>Type de dépôt:</strong> ' . esc_html($data['application_method']) . '</li>';
    }
    if (!empty($data['application_website'])) {
        $description_parts[] = '<li><strong>Site de dépôt:</strong> <a href="' . esc_url($data['application_website']) . '" target="_blank">' . esc_html($data['application_website']) . '</a></li>';
    }
    if (!empty($data['concours_code'])) {
        $description_parts[] = '<li><strong>Code du concours:</strong> ' . esc_html($data['concours_code']) . '</li>';
    }
    
    $description_parts[] = '</ul>';
    
    // Add download section if link exists
    if (!empty($data['download_link'])) {
        $description_parts[] = '<h2>Téléchargement</h2>';
        $description_parts[] = '<p><a href="' . esc_url($data['download_link']) . '" class="download-button" target="_blank" download>📄 Télécharger l\'arrêté d\'ouverture du concours</a></p>';
    }
    
    $description_parts[] = '</div>';
    
    // Add CSS styling
    $description_parts[] = '<style>
        .job-details { font-family: Arial, sans-serif; line-height: 1.6; }
        .job-details h2 { color: #2271b1; margin-top: 20px; margin-bottom: 10px; border-bottom: 2px solid #2271b1; padding-bottom: 5px; }
        .job-details p { margin: 10px 0; }
        .job-description-list { list-style: none; padding: 0; }
        .job-description-list li { padding: 8px 0; border-bottom: 1px solid #eee; }
        .job-description-list li:last-child { border-bottom: none; }
        .download-button { display: inline-block; padding: 12px 24px; background: #2271b1; color: white; text-decoration: none; border-radius: 4px; margin: 10px 0; }
        .download-button:hover { background: #135e96; color: white; }
    </style>';
    
    $data['description_html'] = implode("\n", $description_parts);
    
    // Clean up individual fields
    foreach ($data as $key => $value) {
        if ($key !== 'description_html') {
            $data[$key] = trim(strip_tags($value));
            $data[$key] = preg_replace('/\s+/', ' ', $data[$key]);
        }
    }
    
    return $data;
}
    
    // AJAX: Bulk scraper
    public function run_scraper_ajax() {
        if (!check_ajax_referer('run_job_scraper', '_ajax_nonce', false)) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }
        
        if (!post_type_exists('jobs')) {
            wp_send_json_error(array('message' => 'Jobs post type not found'));
        }
        
        $result = $this->scrape_and_import_jobs();
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
    
    // Bulk scraper
    public function scrape_and_import_jobs() {
        $max_jobs = get_option('job_scraper_max_jobs', 10);
        $fetch_details = get_option('job_scraper_fetch_details', 1);
        
        $imported = 0;
        $skipped = 0;
        $errors = 0;
        
        try {
            $response = wp_remote_get($this->listing_url, array(
                'timeout' => 30,
                'sslverify' => false,
                'headers' => array('User-Agent' => 'Mozilla/5.0')
            ));
            
            if (is_wp_error($response)) {
                return array('success' => false, 'message' => $response->get_error_message());
            }
            
            $html = wp_remote_retrieve_body($response);
            
            libxml_use_internal_errors(true);
            $dom = new DOMDocument();
            $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
            @$dom->loadHTML($html);
            libxml_clear_errors();
            
            $xpath = new DOMXPath($dom);
            
            // Find job cards
            $jobs = $xpath->query("//div[contains(@class, 'card')]//a[@href]");
            
            if (!$jobs || $jobs->length === 0) {
                return array('success' => false, 'message' => 'No jobs found');
            }
            
            $job_urls = array();
            foreach ($jobs as $job) {
                $link = $job->getAttribute('href');
                if (!empty($link) && strpos($link, '/concours/details/') !== false) {
                    if (strpos($link, 'http') !== 0) {
                        $link = $this->base_url . $link;
                    }
                    $job_urls[] = $link;
                }
            }
            
            $job_urls = array_unique($job_urls);
            $job_urls = array_slice($job_urls, 0, $max_jobs);
            
            foreach ($job_urls as $url) {
                if ($fetch_details) {
                    $result = $this->import_job_from_url($url);
                    if ($result['success']) {
                        $imported++;
                    } elseif (strpos($result['message'], 'already exists') !== false) {
                        $skipped++;
                    } else {
                        $errors++;
                    }
                } else {
                    $imported++;
                }
                
                usleep(500000); // 0.5 second delay
            }
            
            $msg = sprintf('✅ Imported: %d | Skipped: %d duplicates | Errors: %d', $imported, $skipped, $errors);
            return array('success' => true, 'message' => $msg);
            
        } catch (Exception $e) {
            return array('success' => false, 'message' => $e->getMessage());
        }
    }
    
    private function extract($xpath, $context, $query) {
        $nodes = $xpath->query($query, $context);
        return ($nodes && $nodes->length > 0) ? trim($nodes->item(0)->textContent) : '';
    }
}

new EmploiPublicScraper();

// Register settings
add_action('admin_init', function() {
    register_setting('job_scraper_settings', 'job_scraper_max_jobs');
    register_setting('job_scraper_settings', 'job_scraper_skip_duplicates');
    register_setting('job_scraper_settings', 'job_scraper_fetch_details');
});