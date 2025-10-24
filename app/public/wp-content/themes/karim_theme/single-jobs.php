<?php
/**
 * Template for displaying single job posts
 * Save as: single-jobs.php in your theme folder
 */

get_header(); 

// Get all job meta data
$administration = get_post_meta(get_the_ID(), 'administration', true);
$specialty = get_post_meta(get_the_ID(), 'specialty', true);
$grade = get_post_meta(get_the_ID(), 'grade', true);
$positions = get_post_meta(get_the_ID(), 'positions', true);
$recruitment_type = get_post_meta(get_the_ID(), 'recruitment_type', true);
$application_method = get_post_meta(get_the_ID(), 'application_method', true);
$application_website = get_post_meta(get_the_ID(), 'application_website', true);
$concours_code = get_post_meta(get_the_ID(), 'concours_code', true);
$deadline = get_post_meta(get_the_ID(), 'deadline', true);
$exam_date = get_post_meta(get_the_ID(), 'exam_date', true);
$publication_date = get_post_meta(get_the_ID(), 'publication_date', true);
$download_link = get_post_meta(get_the_ID(), 'download_link', true);
$source_url = get_post_meta(get_the_ID(), 'source_url', true);
?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #f5f7fa;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.job-single-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.job-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 50px 40px;
    border-radius: 16px 16px 0 0;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.job-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
    border: 1px solid rgba(255,255,255,0.3);
}

.job-title {
    font-size: 36px;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 20px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.job-meta-header {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.meta-item-header {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    background: rgba(255,255,255,0.15);
    padding: 10px 16px;
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

.meta-item-header i {
    font-size: 18px;
}

.job-body {
    background: white;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.job-content-wrapper {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 0;
}

.job-main-content {
    padding: 40px;
    border-right: 1px solid #e5e7eb;
}

.job-sidebar {
    background: #f9fafb;
    padding: 40px 30px;
}

.section-title {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-title:before {
    content: '';
    width: 4px;
    height: 28px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

.info-grid {
    display: grid;
    gap: 20px;
}

.info-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.info-card:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.info-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    color: #6b7280;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    line-height: 1.5;
}

.info-value a {
    color: #667eea;
    text-decoration: none;
    word-break: break-all;
}

.info-value a:hover {
    text-decoration: underline;
}

.description-list {
    list-style: none;
    padding: 0;
}

.description-list li {
    padding: 18px 0;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.description-list li:last-child {
    border-bottom: none;
}

.description-list li:before {
    content: '✓';
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    flex-shrink: 0;
    font-size: 12px;
    font-weight: bold;
    margin-top: 2px;
}

.description-list strong {
    color: #4b5563;
    font-weight: 600;
    min-width: 140px;
}

.deadline-alert {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-left: 4px solid #f59e0b;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.deadline-alert-icon {
    font-size: 32px;
}

.deadline-alert-content h3 {
    font-size: 16px;
    color: #92400e;
    margin-bottom: 5px;
}

.deadline-alert-content p {
    font-size: 20px;
    font-weight: 700;
    color: #b45309;
    margin: 0;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 24px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.btn-secondary {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-secondary:hover {
    background: #667eea;
    color: white;
}

.btn-download {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
}

.btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
}

.sidebar-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.sidebar-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 15px;
}

.stat-grid {
    display: grid;
    gap: 15px;
}

.stat-item {
    text-align: center;
    padding: 15px;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border-radius: 8px;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    color: #667eea;
    display: block;
}

.stat-label {
    font-size: 12px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 5px;
}

.share-buttons {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.share-btn {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.share-btn:hover {
    transform: translateY(-2px);
}

.share-facebook { background: #1877f2; }
.share-twitter { background: #1da1f2; }
.share-linkedin { background: #0a66c2; }
.share-whatsapp { background: #25d366; }

@media (max-width: 968px) {
    .job-content-wrapper {
        grid-template-columns: 1fr;
    }
    
    .job-main-content {
        border-right: none;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .job-title {
        font-size: 28px;
    }
    
    .job-meta-header {
        gap: 15px;
    }
}

@media (max-width: 640px) {
    .job-header {
        padding: 30px 20px;
    }
    
    .job-main-content,
    .job-sidebar {
        padding: 25px 20px;
    }
    
    .description-list li {
        flex-direction: column;
    }
    
    .description-list strong {
        min-width: auto;
    }
}
</style>

<div class="job-single-container">
    <?php while (have_posts()) : the_post(); ?>
        
        <article id="post-<?php the_ID(); ?>" <?php post_class('job-single'); ?>>
            
            <!-- JOB HEADER -->
            <div class="job-header">
                <?php if ($concours_code): ?>
                    <div class="job-badge">
                        🆔 Code: <?php echo esc_html($concours_code); ?>
                    </div>
                <?php endif; ?>
                
                <h1 class="job-title"><?php the_title(); ?></h1>
                
                <div class="job-meta-header">
                    <?php if ($administration): ?>
                        <div class="meta-item-header">
                            <i>🏢</i>
                            <span><?php echo esc_html($administration); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($positions): ?>
                        <div class="meta-item-header">
                            <i>👥</i>
                            <span><?php echo esc_html($positions); ?> Postes</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="meta-item-header">
                        <i>📅</i>
                        <span>Publié le <?php echo get_the_date(); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- JOB BODY -->
            <div class="job-body">
                <div class="job-content-wrapper">
                    
                    <!-- MAIN CONTENT -->
                    <div class="job-main-content">
                        
                        <!-- DEADLINE ALERT -->
                        <?php if ($deadline): ?>
                            <div class="deadline-alert">
                                <div class="deadline-alert-icon">⏰</div>
                                <div class="deadline-alert-content">
                                    <h3>Date limite de candidature</h3>
                                    <p><?php echo esc_html($deadline); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- DESCRIPTION SECTION -->
                        <h2 class="section-title">📋 Description du poste</h2>
                        
                        <ul class="description-list">
                            <?php if ($specialty): ?>
                                <li>
                                    <div>
                                        <strong>Spécialité:</strong>
                                        <span><?php echo esc_html($specialty); ?></span>
                                    </div>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($grade): ?>
                                <li>
                                    <div>
                                        <strong>Grade:</strong>
                                        <span><?php echo esc_html($grade); ?></span>
                                    </div>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($recruitment_type): ?>
                                <li>
                                    <div>
                                        <strong>Type de recrutement:</strong>
                                        <span><?php echo esc_html($recruitment_type); ?></span>
                                    </div>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($application_method): ?>
                                <li>
                                    <div>
                                        <strong>Mode de dépôt:</strong>
                                        <span><?php echo esc_html($application_method); ?></span>
                                    </div>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($exam_date): ?>
                                <li>
                                    <div>
                                        <strong>Date du concours:</strong>
                                        <span><?php echo esc_html($exam_date); ?></span>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                        
                        <!-- ACTION BUTTONS -->
                        <div class="action-buttons">
                            <?php if ($application_website): ?>
                                <a href="<?php echo esc_url($application_website); ?>" 
                                   class="btn btn-primary" 
                                   target="_blank" 
                                   rel="noopener">
                                    🚀 Postuler maintenant
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($download_link): ?>
                                <a href="<?php echo esc_url($download_link); ?>" 
                                   class="btn btn-download" 
                                   target="_blank" 
                                   download>
                                    📄 Télécharger l'arrêté
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($source_url): ?>
                                <a href="<?php echo esc_url($source_url); ?>" 
                                   class="btn btn-secondary" 
                                   target="_blank">
                                    🔗 Voir l'annonce originale
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- SIDEBAR -->
                    <div class="job-sidebar">
                        
                        <!-- KEY INFO CARD -->
                        <div class="sidebar-card">
                            <h3>📊 Informations clés</h3>
                            <div class="info-grid">
                                <?php if ($positions): ?>
                                    <div class="info-card">
                                        <div class="info-label">👥 Postes disponibles</div>
                                        <div class="info-value"><?php echo esc_html($positions); ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($deadline): ?>
                                    <div class="info-card">
                                        <div class="info-label">⏰ Date limite</div>
                                        <div class="info-value"><?php echo esc_html($deadline); ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($publication_date): ?>
                                    <div class="info-card">
                                        <div class="info-label">📅 Publication</div>
                                        <div class="info-value"><?php echo esc_html($publication_date); ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($concours_code): ?>
                                    <div class="info-card">
                                        <div class="info-label">🆔 Code concours</div>
                                        <div class="info-value"><?php echo esc_html($concours_code); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- SHARE CARD -->
                        <div class="sidebar-card">
                            <h3>📤 Partager</h3>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                                   class="share-btn share-facebook" 
                                   target="_blank">
                                    FB
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                                   class="share-btn share-twitter" 
                                   target="_blank">
                                    𝕏
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                                   class="share-btn share-linkedin" 
                                   target="_blank">
                                    in
                                </a>
                                <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' - ' . get_permalink()); ?>" 
                                   class="share-btn share-whatsapp" 
                                   target="_blank">
                                    WA
                                </a>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
            
        </article>
        
        <!-- RELATED JOBS SECTION -->
        <?php
        $current_admin = get_post_meta(get_the_ID(), 'administration', true);
        
        $related_args = array(
            'post_type' => 'jobs',
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        // Try to get jobs from same organization
        if (!empty($current_admin)) {
            $related_args['meta_query'] = array(
                array(
                    'key' => 'administration',
                    'value' => $current_admin,
                    'compare' => '='
                )
            );
        }
        
        $related_query = new WP_Query($related_args);
        
        // If no related jobs from same org, get latest jobs
        if (!$related_query->have_posts()) {
            $related_args['meta_query'] = array();
            $related_query = new WP_Query($related_args);
        }
        
        if ($related_query->have_posts()) :
        ?>
        
        <div style="margin-top: 60px;">
            <h2 class="section-title" style="margin-bottom: 30px;">💼 Offres similaires</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); 
                    $rel_admin = get_post_meta(get_the_ID(), 'administration', true);
                    $rel_positions = get_post_meta(get_the_ID(), 'positions', true);
                    $rel_deadline = get_post_meta(get_the_ID(), 'deadline', true);
                    $rel_code = get_post_meta(get_the_ID(), 'concours_code', true);
                ?>
                
                <div class="related-job-card">
                    <div style="padding: 25px; border-bottom: 1px solid #e5e7eb;">
                        <?php if ($rel_code): ?>
                            <div style="display: inline-block; background: #f3f4f6; color: #6b7280; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 12px;">
                                <?php echo esc_html($rel_code); ?>
                            </div>
                        <?php endif; ?>
                        
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 12px; line-height: 1.4;">
                            <a href="<?php the_permalink(); ?>" style="color: #1f2937; text-decoration: none;">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <?php if ($rel_admin): ?>
                            <div style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 14px;">
                                <span>🏢</span>
                                <span><?php echo esc_html(substr($rel_admin, 0, 50)) . (strlen($rel_admin) > 50 ? '...' : ''); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="padding: 20px 25px; background: #f9fafb;">
                        <div style="display: grid; gap: 10px; font-size: 14px; color: #4b5563;">
                            <?php if ($rel_positions): ?>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span>👥</span>
                                    <span><?php echo esc_html($rel_positions); ?> postes</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($rel_deadline): ?>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span>⏰</span>
                                    <span><?php echo esc_html($rel_deadline); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="padding: 20px 25px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 13px; color: #9ca3af;">
                            <?php echo human_time_diff(get_post_time('U'), current_time('timestamp')); ?>
                        </span>
                        <a href="<?php the_permalink(); ?>" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600;">
                            Voir détails →
                        </a>
                    </div>
                </div>
                
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo get_post_type_archive_link('jobs'); ?>" 
                   style="display: inline-flex; align-items: center; gap: 10px; padding: 14px 32px; background: white; color: #667eea; border: 2px solid #667eea; text-decoration: none; border-radius: 12px; font-size: 16px; font-weight: 600; transition: all 0.3s ease;">
                    📋 Voir toutes les offres
                </a>
            </div>
        </div>
        
        <?php endif; ?>
        
    <?php endwhile; ?>
</div>

<style>
.related-job-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.related-job-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #667eea;
}

.related-job-card h3 a:hover {
    color: #667eea;
}
</style>

<?php get_footer(); ?>