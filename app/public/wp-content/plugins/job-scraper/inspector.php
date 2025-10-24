<?php
/**
 * Site Structure Inspector
 * Add this to your plugin to help debug and find the right selectors
 * Create a new file: /wp-content/plugins/job-scraper/inspector.php
 */

// Add inspector page to admin menu
add_action('admin_menu', function() {
    add_submenu_page(
        'job-scraper',
        'Site Inspector',
        'Site Inspector',
        'manage_options',
        'job-scraper-inspector',
        'render_inspector_page'
    );
});

function render_inspector_page() {
    ?>
    <div class="wrap">
        <h1>Site Structure Inspector</h1>
        <p>Use this tool to inspect the HTML structure of emploi-public.ma and find the correct selectors.</p>
        
        <div class="card">
            <h2>Inspect Page</h2>
            <form method="post" id="inspector-form">
                <?php wp_nonce_field('inspect_site', 'inspect_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">URL to Inspect</th>
                        <td>
                            <input type="url" 
                                   name="inspect_url" 
                                   value="https://www.emploi-public.ma/fr/" 
                                   style="width: 100%; max-width: 500px;"
                                   required>
                            <p class="description">Enter the URL you want to inspect</p>
                        </td>
                    </tr>
                </table>
                <button type="submit" name="action" value="inspect" class="button button-primary">
                    Inspect Page
                </button>
            </form>
        </div>
        
        <?php
        if (isset($_POST['action']) && $_POST['action'] === 'inspect' && check_admin_referer('inspect_site', 'inspect_nonce')) {
            $url = esc_url_raw($_POST['inspect_url']);
            inspect_page_structure($url);
        }
        ?>
    </div>
    <?php
}

function inspect_page_structure($url) {
    echo '<div class="card" style="margin-top: 20px;">';
    echo '<h2>Inspection Results</h2>';
    
    // Fetch the page
    $response = wp_remote_get($url, array(
        'timeout' => 30,
        'sslverify' => false,
        'headers' => array(
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        )
    ));
    
    if (is_wp_error($response)) {
        echo '<div class="notice notice-error"><p>Error: ' . esc_html($response->get_error_message()) . '</p></div>';
        echo '</div>';
        return;
    }
    
    $html = wp_remote_retrieve_body($response);
    
    // Parse HTML
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML($html);
    libxml_clear_errors();
    
    $xpath = new DOMXPath($dom);
    
    echo '<div class="notice notice-success"><p>✓ Page loaded successfully!</p></div>';
    
    // Look for common job listing patterns
    echo '<h3>Detected Structures</h3>';
    
    $patterns = array(
        'Articles' => "//article",
        'Divs with "job"' => "//div[contains(@class, 'job')]",
        'Divs with "offer"' => "//div[contains(@class, 'offer')]",
        'Divs with "post"' => "//div[contains(@class, 'post')]",
        'Divs with "item"' => "//div[contains(@class, 'item')]",
        'List items' => "//li[contains(@class, 'job')] | //li[contains(@class, 'offer')]",
        'Links in titles' => "//h2/a | //h3/a",
    );
    
    echo '<table class="widefat striped">';
    echo '<thead><tr><th>Pattern</th><th>Count Found</th><th>XPath Query</th></tr></thead><tbody>';
    
    foreach ($patterns as $label => $query) {
        $nodes = $xpath->query($query);
        $count = $nodes->length;
        $color = $count > 0 ? 'green' : 'red';
        
        echo '<tr>';
        echo '<td><strong>' . esc_html($label) . '</strong></td>';
        echo '<td style="color: ' . $color . ';">' . $count . ' found</td>';
        echo '<td><code>' . esc_html($query) . '</code></td>';
        echo '</tr>';
    }
    
    echo '</tbody></table>';
    
    // Show sample HTML snippets
    echo '<h3>Sample HTML Snippets</h3>';
    echo '<p>Here are the first few job-related elements found:</p>';
    
    $sample_query = "//article | //div[contains(@class, 'job')] | //div[contains(@class, 'offer')]";
    $sample_nodes = $xpath->query($sample_query);
    
    if ($sample_nodes->length > 0) {
        $shown = 0;
        foreach ($sample_nodes as $node) {
            if ($shown >= 3) break;
            
            echo '<div style="background: #f5f5f5; padding: 15px; margin: 10px 0; border-left: 3px solid #0066cc; overflow-x: auto;">';
            echo '<strong>Element ' . ($shown + 1) . ':</strong><br>';
            
            // Get the outer HTML
            $temp_dom = new DOMDocument();
            $temp_dom->appendChild($temp_dom->importNode($node, true));
            $html_output = $temp_dom->saveHTML();
            
            // Truncate if too long
            if (strlen($html_output) > 2000) {
                $html_output = substr($html_output, 0, 2000) . '...';
            }
            
            echo '<pre style="white-space: pre-wrap; word-wrap: break-word;">' . esc_html($html_output) . '</pre>';
            echo '</div>';
            
            $shown++;
        }
    } else {
        echo '<p>No job-related elements found with common patterns. You may need to inspect the page manually.</p>';
    }
    
    // Show all classes used on the page
    echo '<h3>All CSS Classes on Page</h3>';
    echo '<p>These are all the classes found. Look for ones related to jobs:</p>';
    
    $all_elements = $xpath->query("//*[@class]");
    $classes = array();
    
    foreach ($all_elements as $element) {
        $class_string = $element->getAttribute('class');
        $element_classes = explode(' ', $class_string);
        foreach ($element_classes as $class) {
            if (!empty($class)) {
                if (!isset($classes[$class])) {
                    $classes[$class] = 0;
                }
                $classes[$class]++;
            }
        }
    }
    
    arsort($classes);
    $classes = array_slice($classes, 0, 50, true);
    
    echo '<div style="background: #f9f9f9; padding: 15px; max-height: 300px; overflow-y: auto;">';
    echo '<table class="widefat"><thead><tr><th>Class Name</th><th>Count</th></tr></thead><tbody>';
    foreach ($classes as $class => $count) {
        // Highlight job-related classes
        $highlight = (stripos($class, 'job') !== false || 
                     stripos($class, 'offer') !== false || 
                     stripos($class, 'post') !== false) ? 
                     'style="background: #ffff99;"' : '';
        
        echo '<tr ' . $highlight . '>';
        echo '<td><code>' . esc_html($class) . '</code></td>';
        echo '<td>' . $count . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
    
    // Provide recommendations
    echo '<h3>Recommendations</h3>';
    echo '<div class="notice notice-info">';
    echo '<p><strong>Next Steps:</strong></p>';
    echo '<ol>';
    echo '<li>Look at the "Sample HTML Snippets" above to understand the structure</li>';
    echo '<li>Identify the CSS classes or HTML tags that contain job listings</li>';
    echo '<li>Update the XPath queries in your scraper\'s <code>scrape_and_import_jobs()</code> function</li>';
    echo '<li>Look for classes highlighted in yellow in the classes table</li>';
    echo '<li>Test your scraper with the new selectors</li>';
    echo '</ol>';
    echo '</div>';
    
    echo '</div>'; // Close card
}