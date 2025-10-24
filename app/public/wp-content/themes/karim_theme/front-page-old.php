<?php
/**
 * Homepage Template
 * Template Name: Homepage
 * Save as: page-home.php or front-page.php in your theme folder
 */

get_header(); ?>

<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 100px 20px 120px;
    position: relative;
    overflow: hidden;
}

.hero-section:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,197.3C1248,203,1344,149,1392,122.7L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
    background-size: cover;
    background-position: bottom;
    opacity: 0.3;
}

.hero-content {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
    color: white;
    position: relative;
    z-index: 1;
}

.hero-title {
    font-size: 56px;
    font-weight: 800;
    margin-bottom: 25px;
    line-height: 1.2;
    text-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.hero-subtitle {
    font-size: 22px;
    margin-bottom: 40px;
    opacity: 0.95;
    line-height: 1.6;
}

.hero-search {
    max-width: 700px;
    margin: 0 auto;
    background: white;
    padding: 10px;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    display: flex;
    gap: 10px;
}

.hero-search input {
    flex: 1;
    padding: 18px 24px;
    border: none;
    font-size: 16px;
    border-radius: 12px;
}

.hero-search input:focus {
    outline: none;
}

.hero-search button {
    padding: 18px 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.hero-search button:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 60px;
    margin-top: 60px;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    font-size: 48px;
    font-weight: 800;
    display: block;
    margin-bottom: 8px;
}

.hero-stat-label {
    font-size: 16px;
    opacity: 0.9;
}

.section {
    padding: 80px 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-title {
    font-size: 42px;
    font-weight: 800;
    color: #1f2937;
    margin-bottom: 15px;
}

.section-subtitle {
    font-size: 18px;
    color: #6b7280;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.feature-card {
    background: white;
    padding: 40px 30px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    border-color: #667eea;
}

.feature-icon {
    font-size: 64px;
    margin-bottom: 25px;
    display: block;
}

.feature-title {
    font-size: 22px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 15px;
}

.feature-description {
    color: #6b7280;
    line-height: 1.8;
}

.latest-jobs {
    background: #f9fafb;
}

.jobs-carousel {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
}

.cta-section {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    padding: 80px 20px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.cta-section:before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 40px 40px;
    animation: moveBackground 20s linear infinite;
}

@keyframes moveBackground {
    0% { transform: translate(0, 0); }
    100% { transform: translate(40px, 40px); }
}

.cta-content {
    position: relative;
    z-index: 1;
    max-width: 800px;
    margin: 0 auto;
}

.cta-title {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 20px;
}

.cta-description {
    font-size: 20px;
    margin-bottom: 40px;
    opacity: 0.95;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta {
    padding: 18px 40px;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-cta-primary {
    background: white;
    color: #1e3c72;
    box-shadow: 0 6px 20px rgba(255,255,255,0.3);
}

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(255,255,255,0.5);
}

.btn-cta-secondary {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-cta-secondary:hover {
    background: white;
    color: #1e3c72;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 36px;
    }
    
    .hero-subtitle {
        font-size: 18px;
    }
    
    .hero-search {
        flex-direction: column;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 30px;
    }
    
    .section-title {
        font-size: 32px;
    }
    
    .cta-title {
        font-size: 32px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">
            🇲🇦 Trouvez Votre Carrière<br>Dans La Fonction Publique
        </h1>
        <p class="hero-subtitle">
            Accédez aux dernières offres d'emploi et concours des administrations marocaines.<br>
            Votre avenir commence ici.
        </p>
        
        <form action="<?php echo get_post_type_archive_link('jobs'); ?>" method="get" class="hero-search">
            <input type="text" 
                   name="s" 
                   placeholder="Rechercher un poste, une administration..." 
                   aria-label="Rechercher">
            <button type="submit">🔍 Rechercher</button>
        </form>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-number"><?php echo wp_count_posts('jobs')->publish; ?>+</span>
                <span class="hero-stat-label">Offres disponibles</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-number">
                    <?php 
                    $today = new WP_Query(array(
                        'post_type' => 'jobs',
                        'date_query' => array(array('after' => 'today'))
                    ));
                    echo $today->post_count;
                    ?>+
                </span>
                <span class="hero-stat-label">Nouvelles aujourd'hui</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-number">50+</span>
                <span class="hero-stat-label">Administrations</span>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="section">
    <div class="section-header">
        <h2 class="section-title">Pourquoi Nous Choisir ?</h2>
        <p class="section-subtitle">Des services conçus pour faciliter votre recherche d'emploi</p>
    </div>
    
    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">⚡</span>
            <h3 class="feature-title">Mises à jour en temps réel</h3>
            <p class="feature-description">
                Recevez les dernières offres d'emploi dès leur publication officielle.
            </p>
        </div>
        
        <div class="feature-card">
            <span class="feature-icon">🎯</span>
            <h3 class="feature-title">Filtres intelligents</h3>
            <p class="feature-description">
                Trouvez facilement les offres qui correspondent à votre profil et vos critères.
            </p>
        </div>
        
        <div class="feature-card">
            <span class="feature-icon">📱</span>
            <h3 class="feature-title">100% gratuit</h3>
            <p class="feature-description">
                Accédez à toutes les fonctionnalités sans frais, sans inscription obligatoire.
            </p>
        </div>
        
        <div class="feature-card">
            <span class="feature-icon">🔔</span>
            <h3 class="feature-title">Alertes personnalisées</h3>
            <p class="feature-description">
                Soyez notifié instantanément des nouvelles offres correspondant à vos critères.
            </p>
        </div>
        
        <div class="feature-card">
            <span class="feature-icon">📄</span>
            <h3 class="feature-title">Documents officiels</h3>
            <p class="feature-description">
                Téléchargez directement les arrêtés et avis de concours officiels.
            </p>
        </div>
        
        <div class="feature-card">
            <span class="feature-icon">💼</span>
            <h3 class="feature-title">Guide complet</h3>
            <p class="feature-description">
                Conseils et ressources pour réussir vos candidatures et concours.
            </p>
        </div>
    </div>
</section>

<!-- LATEST JOBS SECTION -->
<section class="section latest-jobs">
    <div class="section-header">
        <h2 class="section-title">Dernières Offres d'Emploi</h2>
        <p class="section-subtitle">Les opportunités les plus récentes</p>
    </div>
    
    <div class="jobs-carousel">
        <?php
        $latest_jobs = new WP_Query(array(
            'post_type' => 'jobs',
            'posts_per_page' => 6,
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        if ($latest_jobs->have_posts()) :
            while ($latest_jobs->have_posts()) : $latest_jobs->the_post();
                $administration = get_post_meta(get_the_ID(), 'administration', true);
                $positions = get_post_meta(get_the_ID(), 'positions', true);
                $deadline = get_post_meta(get_the_ID(), 'deadline', true);
                $concours_code = get_post_meta(get_the_ID(), 'concours_code', true);
        ?>
        
        <article class="job-card">
            <div class="job-card-header">
                <div class="job-card-badges">
                    <?php if ((time() - get_post_time('U')) < (3 * 24 * 60 * 60)): ?>
                        <span class="badge badge-new">Nouveau</span>
                    <?php endif; ?>
                    <?php if ($concours_code): ?>
                        <span class="badge badge-code"><?php echo esc_html($concours_code); ?></span>
                    <?php endif; ?>
                </div>
                
                <h2 class="job-card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                
                <?php if ($administration): ?>
                    <div class="job-card-org">
                        <span class="meta-icon">🏢</span>
                        <span><?php echo esc_html($administration); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="job-card-body">
                <div class="job-card-meta">
                    <?php if ($positions): ?>
                        <div class="meta-item">
                            <span class="meta-icon">👥</span>
                            <span><?php echo esc_html($positions); ?> postes</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($deadline): ?>
                        <div class="meta-item">
                            <span class="meta-icon">⏰</span>
                            <span><?php echo esc_html($deadline); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="job-card-footer">
                <span class="job-date">
                    Il y a <?php echo human_time_diff(get_post_time('U'), current_time('timestamp')); ?>
                </span>
                <a href="<?php the_permalink(); ?>" class="job-apply-btn">
                    Voir détails →
                </a>
            </div>
        </article>
        
        <?php 
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
    
    <div style="text-align: center; margin-top: 50px;">
        <a href="<?php echo get_post_type_archive_link('jobs'); ?>" 
           class="btn-cta btn-cta-primary" 
           style="color: #1e3c72;">
            Voir toutes les offres →
        </a>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="cta-content">
        <h2 class="cta-title">Prêt à Commencer Votre Carrière ?</h2>
        <p class="cta-description">
            Parcourez des centaines d'offres d'emploi dans la fonction publique marocaine
        </p>
        <div class="cta-buttons">
            <a href="<?php echo get_post_type_archive_link('jobs'); ?>" class="btn-cta btn-cta-primary">
                🔍 Explorer les offres
            </a>
            <a href="<?php echo home_url('/guide-concours'); ?>" class="btn-cta btn-cta-secondary">
                📚 Guide des concours
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>