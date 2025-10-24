<?php
/**
 * Debug Scraper - Add this temporarily to see ALL text on the page
 * This will help us find exactly where the data is
 */

// Add this as a separate submenu for debugging
add_action('admin_menu', function() {
    add_submenu_page(
        'job-scraper',
        'Debug Scraper',
        'Debug Tool',
        'manage_options',
        'job-debug-scraper',
        'render_debug_scraper'
    );
}, 30);

function render_debug_scraper() {
    ?>
    <div class="wrap">
        <h1>🔧 Debug Scraper</h1>
        <p>This tool extracts ALL visible text from a job page to help identify where data is located.</p>
        
        <div class="card" style="padding: 25px; background: white; max-width: 900px;">
            <form method="post">
                <?php wp_nonce_field('debug_scrape', 'debug_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th>Job URL</th>
                        <td>
                            <input type="url" 
                                   name="debug_url" 
                                   value="https://www.emploi-public.ma/fr/concours/details/c71931d3-9ece-4a11-bc13-242749fa0239" 
                                   style="width: 100%; max-width: 600px;">
                        </td>
                    </tr>
                </table>
                <button type="submit" name="action" value="debug" class="button button-primary button-hero">
                    🔍 Extract All Text
                </button>
            </form>
        </div>
        
        <?php
        if (isset($_POST['action']) && $_POST['action'] === 'debug' && check_admin_referer('debug_scrape', 'debug_nonce')) {
            $url = esc_url_raw($_POST['debug_url']);
            debug_extract_all_text($url);
        }
        ?>
    </div>
    <?php
}

function debug_extract_all_text($url) {
    echo '<div class="card" style="padding: 25px; background: white; max-width: 1200px; margin-top: 20px;">';
    echo '<h2>📋 All Text Content from Page</h2>';
    
    $response = wp_remote_get($url, array(
        'timeout' => 30,
        'sslverify' => false,
        'headers' => array('User-Agent' => 'Mozilla/5.0')
    ));
    
    if (is_wp_error($response)) {
        echo '<div class="notice notice-error"><p>Error: ' . esc_html($response->get_error_message()) . '</p></div>';
        echo '</div>';
        return;
    }
    
    $html = wp_remote_retrieve_body($response);
    
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
    @$dom->loadHTML($html);
    libxml_clear_errors();
    
    $xpath = new DOMXPath($dom);
    
    // Extract all cards
    echo '<h3>📦 All Card Elements</h3>';
    $cards = $xpath->query("//div[contains(@class, 'card')]");
    
    if ($cards && $cards->length > 0) {
        echo '<p>Found ' . $cards->length . ' card elements on the page.</p>';
        
        foreach ($cards as $index => $card) {
            $card_html = $dom->saveHTML($card);
            $card_text = trim($card->textContent);
            
            // Skip if card is too small
            if (strlen($card_text) < 10) continue;
            
            echo '<div style="background: #f9f9f9; border: 2px solid #2271b1; padding: 15px; margin: 15px 0; border-radius: 6px;">';
            echo '<h4 style="color: #2271b1; margin: 0 0 10px 0;">Card #' . ($index + 1) . '</h4>';
            
            // Show card classes
            $card_classes = $card->getAttribute('class');
            if (!empty($card_classes)) {
                echo '<p><strong>Classes:</strong> <code>' . esc_html($card_classes) . '</code></p>';
            }
            
            // Show text content (cleaned up)
            $lines = explode("\n", $card_text);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines);
            
            echo '<div style="background: white; padding: 15px; border-radius: 4px; max-height: 300px; overflow-y: auto;">';
            echo '<pre style="white-space: pre-wrap; margin: 0; font-family: monospace; font-size: 13px;">';
            foreach ($lines as $line) {
                if (!empty($line)) {
                    // Highlight important keywords
                    $highlighted = $line;
                    $keywords = array('Organisme', 'Lieu', 'Date limite', 'Type', 'Postes', 'Référence', 'Diplôme', 'Conditions');
                    foreach ($keywords as $keyword) {
                        if (stripos($line, $keyword) !== false) {
                            $highlighted = '<span style="background: yellow; font-weight: bold;">' . esc_html($line) . '</span>';
                            break;
                        }
                    }
                    if ($highlighted === $line) {
                        $highlighted = esc_html($line);
                    }
                    echo $highlighted . "\n";
                }
            }
            echo '</pre></div>';
            
            // Show truncated HTML
            echo '<details style="margin-top: 10px;">';
            echo '<summary style="cursor: pointer; color: #2271b1; font-weight: 600;">🔍 Show HTML Structure</summary>';
            echo '<div style="background: #23282d; color: #f0f0f1; padding: 15px; border-radius: 4px; margin-top: 10px; max-height: 300px; overflow: auto;">';
            echo '<pre style="color: #f0f0f1; margin: 0; font-size: 11px;">';
            
            $html_display = htmlentities($card_html);
            if (strlen($html_display) > 2000) {
                $html_display = substr($html_display, 0, 2000) . '...';
            }
            echo $html_display;
            
            echo '</pre></div></details>';
            echo '</div>';
        }
    }
    
    // Extract all text with structure preserved
    echo '<h3 style="margin-top: 40px;">📄 Complete Text Content (Structured)</h3>';
    echo '<div style="background: #f5f5f5; padding: 20px; border-radius: 6px; max-height: 600px; overflow-y: auto;">';
    echo '<pre style="white-space: pre-wrap; font-family: monospace; font-size: 12px;">';
    
    $body = $xpath->query("//body")->item(0);
    if ($body) {
        $all_text = $body->textContent;
        $lines = explode("\n", $all_text);
        $lines = array_map('trim', $lines);
        $lines = array_filter($lines);
        
        foreach ($lines as $line) {
            if (!empty($line)) {
                // Highlight keywords
                $keywords = array('Organisme', 'Lieu', 'Date limite', 'Type', 'Postes', 'Référence', 'Publication', 'Diplôme', 'Conditions', 'Ministère');
                $is_keyword = false;
                foreach ($keywords as $keyword) {
                    if (stripos($line, $keyword) !== false) {
                        echo '<span style="background: yellow; color: black; font-weight: bold;">' . esc_html($line) . '</span>' . "\n";
                        $is_keyword = true;
                        break;
                    }
                }
                if (!$is_keyword) {
                    echo esc_html($line) . "\n";
                }
            }
        }
    }
    
    echo '</pre></div>';
    
    // Extract specific patterns
    echo '<h3 style="margin-top: 40px;">🎯 Pattern Matching Results</h3>';
    echo '<table class="widefat striped"><thead><tr><th>Pattern</th><th>Result</th></tr></thead><tbody>';
    
    $patterns = array(
        'Lines containing "Organisme"' => "//*[contains(text(), 'Organisme')]",
        'Lines containing "Lieu"' => "//*[contains(text(), 'Lieu')]",
        'Lines containing "Date limite"' => "//*[contains(text(), 'Date limite')]",
        'Lines containing "Ministère"' => "//*[contains(text(), 'Ministère')]",
        'All <strong> tags' => "//strong",
        'All <label> tags' => "//label",
        'All <dt> tags' => "//dt",
        'Card titles' => "//div[contains(@class, 'card-title')]",
        'Card text' => "//div[contains(@class, 'card-text')]",
        'Card footers' => "//div[contains(@class, 'card-footer')]"
    );
    
    foreach ($patterns as $pattern_name => $query) {
        $nodes = $xpath->query($query);
        echo '<tr><td><strong>' . esc_html($pattern_name) . '</strong></td><td>';
        
        if ($nodes && $nodes->length > 0) {
            echo '<span style="color: green;">' . $nodes->length . ' found:</span><br>';
            $shown = 0;
            foreach ($nodes as $node) {
                if ($shown >= 3) {
                    echo '<em>... and ' . ($nodes->length - $shown) . ' more</em>';
                    break;
                }
                $text = trim($node->textContent);
                if (!empty($text) && strlen($text) < 200) {
                    echo '<code style="background: #f0f0f0; padding: 4px 8px; display: block; margin: 4px 0;">' . esc_html($text) . '</code>';
                    $shown++;
                }
            }
        } else {
            echo '<span style="color: red;">Not found</span>';
        }
        
        echo '</td></tr>';
    }
    
    echo '</tbody></table>';
    
    echo '</div>';
}
?>