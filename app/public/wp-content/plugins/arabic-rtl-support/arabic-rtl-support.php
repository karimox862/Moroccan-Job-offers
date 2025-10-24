<?php
/**
 * Plugin Name: Arabic RTL Support for Jobs
 * Description: Adds Arabic/RTL support and language switcher for job portal
 * Version: 1.0
 * Author: KARIM AIT SIDI LAHCEN :)
 */

if (!defined('ABSPATH')) exit;

class Arabic_RTL_Support {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('wp_footer', array($this, 'add_language_switcher'));
        add_action('add_meta_boxes', array($this, 'add_arabic_meta_box'));
        add_action('save_post', array($this, 'save_arabic_meta'));
        add_filter('the_content', array($this, 'enhance_job_display'), 20);
    }
    
    public function enqueue_styles() {
        $rtl_css = "
        /* RTL Support */
        body.rtl,
        body[dir='rtl'] {
            direction: rtl;
            text-align: right;
        }
        
        .rtl .hero-search,
        .rtl .job-card,
        .rtl .feature-card,
        .rtl .meta-item {
            direction: rtl;
            text-align: right;
        }
        
        .rtl .job-card-badges,
        .rtl .job-card-meta {
            flex-direction: row-reverse;
        }
        
        .rtl .meta-item {
            flex-direction: row-reverse;
        }
        
        .arabic-text {
            font-family: 'Cairo', 'Tajawal', 'Amiri', -apple-system, sans-serif;
            line-height: 1.8;
        }
        
        /* Language Switcher */
        .language-switcher {
            position: fixed;
            bottom: 30px;
            left: 30px;
            z-index: 9999;
            background: white;
            padding: 12px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: flex;
            gap: 10px;
        }
        
        .language-switcher button {
            background: transparent;
            border: 2px solid #e5e7eb;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .language-switcher button.active {
            background: #1e40af;
            color: white;
            border-color: #1e40af;
        }
        
        .language-switcher button:hover:not(.active) {
            border-color: #1e40af;
            color: #1e40af;
        }
        
        @media (max-width: 768px) {
            .language-switcher {
                left: 50%;
                transform: translateX(-50%);
                bottom: 20px;
            }
        }
        ";
        
        wp_add_inline_style('wp-block-library', $rtl_css);
    }
    
    public function add_language_switcher() {
        ?>
        <div class="language-switcher">
            <button onclick="switchLanguage('ar')" class="lang-btn" data-lang="ar">العربية</button>
            <button onclick="switchLanguage('fr')" class="lang-btn" data-lang="fr">Français</button>
        </div>
        
        <script>
        function switchLanguage(lang) {
            document.body.classList.remove('rtl', 'ltr');
            document.body.classList.add(lang === 'ar' ? 'rtl' : 'ltr');
            document.body.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            
            document.querySelectorAll('.job-card, .feature-card, .hero-search').forEach(el => {
                el.classList.toggle('rtl', lang === 'ar');
            });
            
            document.querySelectorAll('.lang-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.lang === lang);
            });
            
            localStorage.setItem('preferred_language', lang);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const savedLang = localStorage.getItem('preferred_language') || 'fr';
            switchLanguage(savedLang);
        });
        </script>
        <?php
    }
    
    public function add_arabic_meta_box() {
        add_meta_box(
            'arabic_job_fields',
            'النسخة العربية - Arabic Version',
            array($this, 'render_arabic_meta_box'),
            'jobs',
            'normal',
            'high'
        );
    }
    
    public function render_arabic_meta_box($post) {
        wp_nonce_field('arabic_meta', 'arabic_meta_nonce');
        
        $title_ar = get_post_meta($post->ID, 'title_ar', true);
        $admin_ar = get_post_meta($post->ID, 'administration_ar', true);
        $desc_ar = get_post_meta($post->ID, 'description_ar', true);
        
        ?>
        <div style="direction: rtl; text-align: right;">
            <p>
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">
                    العنوان بالعربية:
                </label>
                <input type="text" name="title_ar" value="<?php echo esc_attr($title_ar); ?>" 
                       style="width: 100%; padding: 8px; direction: rtl;" dir="rtl">
            </p>
            
            <p>
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">
                    الإدارة بالعربية:
                </label>
                <input type="text" name="administration_ar" value="<?php echo esc_attr($admin_ar); ?>" 
                       style="width: 100%; padding: 8px; direction: rtl;" dir="rtl">
            </p>
            
            <p>
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">
                    الوصف بالعربية:
                </label>
                <textarea name="description_ar" rows="10" 
                          style="width: 100%; padding: 8px; direction: rtl;" dir="rtl"><?php echo esc_textarea($desc_ar); ?></textarea>
            </p>
            
            <p class="description" style="direction: ltr; text-align: left; color: #666;">
                💡 Tip: After importing a job, you can add the Arabic translation here manually.
            </p>
        </div>
        <?php
    }
    
    public function save_arabic_meta($post_id) {
        if (!isset($_POST['arabic_meta_nonce']) || 
            !wp_verify_nonce($_POST['arabic_meta_nonce'], 'arabic_meta')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;
        
        $fields = array('title_ar', 'administration_ar', 'description_ar');
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
            }
        }
    }
    
    public function enhance_job_display($content) {
        if (!is_singular('jobs')) return $content;
        
        global $post;
        
        $source_url = get_post_meta($post->ID, 'source_url', true);
        $download_link = get_post_meta($post->ID, 'download_link', true);
        
        // Add source link
        if ($source_url) {
            $content .= '<div style="margin-top: 30px; padding: 20px; background: #f0f9ff; border-left: 4px solid #1e40af; border-radius: 8px;">';
            $content .= '<p style="margin: 0; font-weight: 600;">Source officielle:</p>';
            $content .= '<a href="' . esc_url($source_url) . '" target="_blank" style="color: #1e40af;">Voir l\'annonce sur emploi-public.ma →</a>';
            $content .= '</div>';
        }
        
        // Add download button prominently if exists
        if ($download_link && !strpos($content, $download_link)) {
            $content .= '<div style="margin-top: 20px; text-align: center;">';
            $content .= '<a href="' . esc_url($download_link) . '" class="button" target="_blank" download style="display: inline-block; padding: 15px 30px; background: #2271b1; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">📄 Télécharger l\'arrêté</a>';
            $content .= '</div>';
        }
        
        return $content;
    }
}

new Arabic_RTL_Support();