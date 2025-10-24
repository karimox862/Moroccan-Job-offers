<?php
/**
 * Enhanced Job Inspector - Analyzes individual job pages
 * Add this to your job-scraper plugin or use as separate tool
 */

// Add inspector submenu
add_action('admin_menu', function() {
    add_submenu_page(
        'job-scraper',
        'Job Page Inspector',
        'Page Inspector',
        'manage_options',
        'job-page-inspector',
        'render_job_page_inspector'
    );
}, 20);

function render_job_page_inspector() {
    ?>
    <div class="wrap">
        <h1>🔍 Job Page Inspector</h1>
        <p>Analyze a specific job page to find the correct selectors for all fields.</p>
        
        <div class="card" style="padding: 25px; background: white; max-width: 900px;">
            <h2>Inspect Job Page</h2>
            <form method="post" id="inspector-form">
                <?php wp_nonce_field('inspect_job_page', 'inspect_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Job URL</th>
                        <td>
                            <input type="url" 
                                   name="inspect_url" 
                                   value="<?php echo isset($_POST['inspect_url']) ? esc_attr($_POST['inspect_url']) : 'https://www.emploi-public.ma/fr/concours/details/c71931d3-9ece-4a11-bc13-242749fa0239'; ?>" 
                                   style="width: 100%; max-width: 600px;"
                                   required>
                            <p class="description">Enter the full URL of a job detail page</p>
                        </td>
                    </tr>
                </table>
                
                <button type="submit" name="action" value="inspect" class="button button-primary button-hero">
                    🔍 Inspect This Page
                </button>
            </form>
        </div>
        
        <?php
        if (isset($_POST['action']) && $_POST['action'] === 'inspect' && check_admin_referer('inspect_job_page', 'inspect_nonce')) {
            $url = esc_url_raw($_POST['inspect_url']);
            inspect_job_page_structure($url);
        }
        ?>
        
        <div class="card" style="padding: 25px; background: #f0f6fc; max-width: 900px; margin-top: 20px;">
            <h2>💡 What This Inspector Does</h2>
            <ol style="margin-left: 20px; line-height: 1.8;">
                <li>Fetches the job page HTML</li>
                <li>Analyzes the page structure</li>
                <li>Identifies all important fields</li>
                <li>Shows you the actual data found</li>
                <li>Provides the exact XPath selectors to use</li>
                <li>Displays sample HTML snippets</li>
            </ol>
        </div>
    </div>
    <?php
}

function inspect_job_page_structure($url) {
    echo '<div class="card" style="padding: 25px; background: white; max-width: 1200px; margin-top: 20px;">';
    echo '<h2>📊 Inspection Results for:</h2>';
    echo '<p style="font-family: monospace; background: #f5f5f5; padding: 10px; border-radius: 4px;">' . esc_html($url) . '</p>';
    
    // Fetch the page
    $response = wp_remote_get($url, array(
        'timeout' => 30,
        'sslverify' => false,
        'headers' => array(
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language' => 'fr-FR,fr;q=0.9,en-US;q=0.8,en;q=0.7'
        )
    ));
    
    if (is_wp_error($response)) {
        echo '<div class="notice notice-error"><p>❌ Error: ' . esc_html($response->get_error_message()) . '</p></div>';
        echo '</div>';
        return;
    }
    
    $html = wp_remote_retrieve_body($response);
    $html_size = strlen($html);
    
    echo '<div class="notice notice-success"><p>✅ Page fetched successfully! Size: ' . number_format($html_size) . ' bytes</p></div>';
    
    // Save HTML for download
    $upload_dir = wp_upload_dir();
    $html_file = $upload_dir['path'] . '/job-page-source.html';
    file_put_contents($html_file, $html);
    $html_url = $upload_dir['url'] . '/job-page-source.html';
    
    echo '<p><a href="' . esc_url($html_url) . '" class="button" target="_blank">📄 Download Full HTML Source</a></p>';
    
    // Parse HTML
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
    @$dom->loadHTML($html);
    libxml_clear_errors();
    
    $xpath = new DOMXPath($dom);
    
    // Define search patterns for each field
    $field_patterns = array(
        'Title' => array(
            "//h1",
            "//h2[contains(@class, 'title')]",
            "//*[contains(@class, 'job-title')]",
            "//*[contains(@class, 'titre')]"
        ),
        'Organization/Organisme' => array(
            "//*[contains(text(), 'Organisme')]/following-sibling::*[1]",
            "//*[contains(@class, 'organization')]",
            "//*[contains(@class, 'organisme')]",
            "//div[contains(text(), 'Organisme')]/../div[2]",
            "//label[contains(text(), 'Organisme')]/../*[2]",
            "//dt[contains(text(), 'Organisme')]/following-sibling::dd[1]"
        ),
        'Location/Lieu' => array(
            "//*[contains(text(), 'Lieu')]/following-sibling::*[1]",
            "//*[contains(@class, 'location')]",
            "//div[contains(text(), 'Lieu')]/../div[2]",
            "//label[contains(text(), 'Lieu')]/../*[2]"
        ),
        'Deadline/Date Limite' => array(
            "//*[contains(text(), 'Date limite')]/following-sibling::*[1]",
            "//*[contains(@class, 'deadline')]",
            "//div[contains(text(), 'Date limite')]/../div[2]",
            "//label[contains(text(), 'Date limite')]/../*[2]",
            "//*[contains(text(), 'Date limite:')]"
        ),
        'Type de Concours' => array(
            "//*[contains(text(), 'Type')]/following-sibling::*[1]",
            "//*[contains(@class, 'type')]",
            "//div[contains(text(), 'Type de concours')]/../div[2]"
        ),
        'Nombre de Postes' => array(
            "//*[contains(text(), 'Postes')]/following-sibling::*[1]",
            "//*[contains(text(), 'Nombre de postes')]/following-sibling::*[1]",
            "//div[contains(text(), 'Postes')]/../div[2]"
        ),
        'Description' => array(
            "//div[contains(@class, 'description')]",
            "//div[contains(@class, 'content')]",
            "//div[contains(@class, 'details')]",
            "//section[contains(@class, 'description')]",
            "//article"
        ),
        'Conditions' => array(
            "//*[contains(text(), 'Conditions')]/following-sibling::*[1]",
            "//div[contains(@class, 'conditions')]",
            "//*[contains(text(), 'Diplôme')]/following-sibling::*[1]"
        )
    );
    
    echo '<h3 style="margin-top: 30px; border-bottom: 2px solid #2271b1; padding-bottom: 10px;">🎯 Extracted Data</h3>';
    echo '<table class="widefat striped" style="margin-top: 20px;">';
    echo '<thead><tr>';
    echo '<th style="width: 25%;">Field</th>';
    echo '<th style="width: 40%;">Value Found</th>';
    echo '<th style="width: 35%;">Successful XPath</th>';
    echo '</tr></thead><tbody>';
    
    $found_selectors = array();
    
    foreach ($field_patterns as $field_name => $patterns) {
        $found_value = '';
        $found_xpath = '';
        
        foreach ($patterns as $pattern) {
            $nodes = $xpath->query($pattern);
            if ($nodes && $nodes->length > 0) {
                $found_value = trim($nodes->item(0)->textContent);
                if (!empty($found_value)) {
                    $found_xpath = $pattern;
                    $found_selectors[$field_name] = $pattern;
                    break;
                }
            }
        }
        
        $status_color = !empty($found_value) ? '#d4edda' : '#f8d7da';
        $status_icon = !empty($found_value) ? '✅' : '❌';
        
        echo '<tr style="background: ' . $status_color . ';">';
        echo '<td><strong>' . $status_icon . ' ' . esc_html($field_name) . '</strong></td>';
        
        if (!empty($found_value)) {
            $display_value = strlen($found_value) > 100 ? substr($found_value, 0, 100) . '...' : $found_value;
            echo '<td><code>' . esc_html($display_value) . '</code></td>';
            echo '<td style="font-family: monospace; font-size: 11px; word-break: break-all;">' . esc_html($found_xpath) . '</td>';
        } else {
            echo '<td style="color: #721c24;"><em>Not found</em></td>';
            echo '<td style="color: #721c24;"><em>No working selector</em></td>';
        }
        
        echo '</tr>';
    }
    
    echo '</tbody></table>';
    
    // Show all CSS classes
    echo '<h3 style="margin-top: 30px; border-bottom: 2px solid #2271b1; padding-bottom: 10px;">🏷️ All CSS Classes on Page</h3>';
    $all_elements = $xpath->query("//*[@class]");
    $classes = array();
    
    foreach ($all_elements as $element) {
        $class_string = $element->getAttribute('class');
        $element_classes = explode(' ', $class_string);
        foreach ($element_classes as $class) {
            $class = trim($class);
            if (!empty($class)) {
                if (!isset($classes[$class])) {
                    $classes[$class] = 0;
                }
                $classes[$class]++;
            }
        }
    }
    
    arsort($classes);
    $classes = array_slice($classes, 0, 100, true);
    
    echo '<div style="max-height: 300px; overflow-y: auto; background: #f9f9f9; padding: 15px; border-radius: 4px;">';
    echo '<table class="widefat"><thead><tr><th>Class Name</th><th>Count</th></tr></thead><tbody>';
    
    foreach ($classes as $class => $count) {
        $highlight = (stripos($class, 'job') !== false || 
                     stripos($class, 'offer') !== false || 
                     stripos($class, 'detail') !== false ||
                     stripos($class, 'info') !== false) ? 
                     ' style="background: #fff3cd;"' : '';
        
        echo '<tr' . $highlight . '>';
        echo '<td><code>' . esc_html($class) . '</code></td>';
        echo '<td>' . $count . '</td>';
        echo '</tr>';
    }
    
    echo '</tbody></table></div>';
    
    // Show sample HTML
    echo '<h3 style="margin-top: 30px; border-bottom: 2px solid #2271b1; padding-bottom: 10px;">📄 Sample HTML Structure</h3>';
    
    // Try to find the main content container
    $content_queries = array(
        "//main",
        "//div[contains(@class, 'content')]",
        "//div[contains(@class, 'detail')]",
        "//section",
        "//article"
    );
    
    foreach ($content_queries as $query) {
        $content_nodes = $xpath->query($query);
        if ($content_nodes && $content_nodes->length > 0) {
            echo '<div style="background: #f5f5f5; padding: 15px; border-left: 4px solid #2271b1; overflow-x: auto; max-height: 400px; overflow-y: auto;">';
            echo '<pre style="white-space: pre-wrap; word-wrap: break-word; font-size: 11px;">';
            
            $temp_dom = new DOMDocument();
            $temp_dom->appendChild($temp_dom->importNode($content_nodes->item(0), true));
            $html_output = $temp_dom->saveHTML();
            
            if (strlen($html_output) > 5000) {
                $html_output = substr($html_output, 0, 5000) . "\n\n... (truncated for display)";
            }
            
            echo esc_html($html_output);
            echo '</pre></div>';
            break;
        }
    }
    
    // Generate PHP code
    if (!empty($found_selectors)) {
        echo '<h3 style="margin-top: 30px; border-bottom: 2px solid #2271b1; padding-bottom: 10px;">💻 Generated PHP Code</h3>';
        echo '<p>Use these selectors in your <code>extract_job_details()</code> function:</p>';
        
        echo '<div style="background: #23282d; color: #f0f0f1; padding: 20px; border-radius: 6px; overflow-x: auto;">';
        echo '<pre style="color: #f0f0f1; margin: 0; font-family: monospace; font-size: 12px;">';
        
        echo 'private function extract_job_details($xpath) {' . "\n";
        echo '    $data = array();' . "\n\n";
        
        foreach ($found_selectors as $field => $selector) {
            $field_key = strtolower(str_replace(array('/', ' '), '_', $field));
            echo '    // ' . $field . "\n";
            echo '    $data[\'' . $field_key . '\'] = $this->extract($xpath, null, "' . addslashes($selector) . '");' . "\n\n";
        }
        
        echo '    return $data;' . "\n";
        echo '}';
        
        echo '</pre></div>';
        
        echo '<button class="button button-primary" style="margin-top: 15px;" onclick="copyCode()">📋 Copy Code</button>';
        
        echo '<script>
        function copyCode() {
            var code = document.querySelector("pre").innerText;
            navigator.clipboard.writeText(code).then(function() {
                alert("✅ Code copied to clipboard!");
            });
        }
        </script>';
    }
    
    // Show all IDs
    echo '<h3 style="margin-top: 30px; border-bottom: 2px solid #2271b1; padding-bottom: 10px;">🆔 All Element IDs on Page</h3>';
    $all_ids = $xpath->query("//*[@id]");
    
    if ($all_ids && $all_ids->length > 0) {
        echo '<div style="background: #f9f9f9; padding: 15px; border-radius: 4px;">';
        echo '<ul style="column-count: 3; column-gap: 20px;">';
        
        foreach ($all_ids as $element) {
            $id = $element->getAttribute('id');
            if (!empty($id)) {
                echo '<li><code>' . esc_html($id) . '</code></li>';
            }
        }
        
        echo '</ul></div>';
    } else {
        echo '<p><em>No IDs found on page</em></p>';
    }
    
    echo '</div>'; // Close main card
}

// Helper function for extraction
if (!function_exists('extract_with_xpath')) {
    function extract_with_xpath($xpath, $context, $query) {
        $nodes = $xpath->query($query, $context);
        return ($nodes && $nodes->length > 0) ? trim($nodes->item(0)->textContent) : '';
    }
}