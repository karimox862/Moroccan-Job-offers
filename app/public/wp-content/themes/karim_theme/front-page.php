<?php
/**
 * Homepage Template - Professional Blue Design
 * Template Name: Homepage Professional
 * Save as: page-home.php or front-page.php in your theme folder
 */

get_header(); ?>

<style>
:root {
    --primary-blue: #1e40af;
    --primary-blue-light: #3b82f6;
    --primary-blue-dark: #1e3a8a;
    --secondary-blue: #0ea5e9;
    --accent-blue: #06b6d4;
    --navy: #0f172a;
    --slate: #334155;
    --slate-light: #64748b;
    --background: #f8fafc;
    --white: #ffffff;
    --gradient-primary: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    --gradient-hero: linear-gradient(135deg, #0f172a 0%, #1e40af 50%, #3b82f6 100%);
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
    --shadow-md: 0 4px 12px rgba(30, 64, 175, 0.08);
    --shadow-lg: 0 10px 30px rgba(30, 64, 175, 0.12);
    --shadow-xl: 0 20px 40px rgba(30, 64, 175, 0.15);
}

/* HERO SECTION */
.hero-section {
    background: var(--gradient-hero);
    padding: 120px 20px 140px;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.15) 0%, transparent 50%);
    pointer-events: none;
}

.hero-section::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100px;
    background: linear-gradient(to top, var(--background), transparent);
}

.hero-content {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 50px;
    color: white;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 30px;
    animation: fadeInDown 0.8s ease-out;
}

.hero-title {
    font-size: 58px;
    font-weight: 800;
    color: white;
    margin-bottom: 24px;
    line-height: 1.15;
    letter-spacing: -0.02em;
    animation: fadeInUp 0.8s ease-out 0.2s both;
}

.hero-title .highlight {
    background: linear-gradient(135deg, #60a5fa, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 20px;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 50px;
    line-height: 1.7;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeInUp 0.8s ease-out 0.4s both;
}

/* SEARCH BOX */
.hero-search-wrapper {
    animation: fadeInUp 0.8s ease-out 0.6s both;
}

.hero-search {
    max-width: 750px;
    margin: 0 auto;
    background: white;
    padding: 8px;
    border-radius: 16px;
    box-shadow: var(--shadow-xl);
    display: flex;
    gap: 8px;
    border: 1px solid rgba(30, 64, 175, 0.1);
}

.hero-search input {
    flex: 1;
    padding: 18px 24px;
    border: none;
    font-size: 16px;
    border-radius: 12px;
    color: var(--navy);
    background: transparent;
}

.hero-search input::placeholder {
    color: var(--slate-light);
}

.hero-search input:focus {
    outline: none;
}

.hero-search button {
    padding: 18px 36px;
    background: var(--gradient-primary);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.hero-search button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(30, 64, 175, 0.3);
}

.hero-search button:active {
    transform: translateY(0);
}

/* HERO STATS */
.hero-stats {
    display: flex;
    justify-content: center;
    gap: 80px;
    margin-top: 80px;
    animation: fadeInUp 0.8s ease-out 0.8s both;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    font-size: 52px;
    font-weight: 800;
    color: white;
    display: block;
    margin-bottom: 10px;
    letter-spacing: -0.02em;
}

.hero-stat-label {
    font-size: 15px;
    color: rgba(255, 255, 255, 0.85);
    font-weight: 500;
}

/* SECTION STYLES */
.section {
    padding: 100px 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.section-header {
    text-align: center;
    margin-bottom: 70px;
}

.section-tag {
    display: inline-block;
    background: #dbeafe;
    color: var(--primary-blue);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-title {
    font-size: 44px;
    font-weight: 800;
    color: var(--navy);
    margin-bottom: 18px;
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.section-subtitle {
    font-size: 18px;
    color: var(--slate-light);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.7;
}

/* FEATURES GRID */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 32px;
}

.feature-card {
    background: white;
    padding: 42px 36px;
    border-radius: 20px;
    box-shadow: var(--shadow-md);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(30, 64, 175, 0.08);
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-blue-light);
}

.feature-card:hover::before {
    transform: scaleX(1);
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    margin-bottom: 28px;
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(5deg);
    background: var(--gradient-primary);
}

.feature-title {
    font-size: 22px;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 16px;
    line-height: 1.3;
}

.feature-description {
    color: var(--slate);
    line-height: 1.7;
    font-size: 15px;
}

/* LATEST JOBS SECTION */
.latest-jobs {
    background: var(--background);
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 28px;
}

.job-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: var(--shadow-sm);
    border: 1px solid rgba(30, 64, 175, 0.08);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.job-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-blue-light);
}

.job-card-header {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.job-card-badges {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.badge {
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.badge-new {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-code {
    background: #dbeafe;
    color: var(--primary-blue);
}

.job-card-title {
    margin: 0;
    font-size: 19px;
    line-height: 1.4;
}

.job-card-title a {
    color: var(--navy);
    text-decoration: none;
    font-weight: 700;
    transition: color 0.2s ease;
}

.job-card-title a:hover {
    color: var(--primary-blue);
}

.job-card-org {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--slate);
    font-size: 15px;
    font-weight: 500;
}

.job-card-body {
    flex: 1;
}

.job-card-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--slate);
    font-size: 14px;
}

.meta-icon {
    font-size: 18px;
    width: 24px;
    text-align: center;
}

.job-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.job-date {
    font-size: 13px;
    color: var(--slate-light);
}

.job-apply-btn {
    padding: 10px 20px;
    background: var(--primary-blue);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.job-apply-btn:hover {
    background: var(--primary-blue-dark);
    transform: translateX(4px);
}

/* CTA SECTION */
.cta-section {
    background: var(--gradient-hero);
    padding: 100px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 30% 20%, rgba(59, 130, 246, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 70% 80%, rgba(6, 182, 212, 0.2) 0%, transparent 50%);
}

.cta-content {
    position: relative;
    z-index: 1;
    max-width: 900px;
    margin: 0 auto;
}

.cta-title {
    font-size: 48px;
    font-weight: 800;
    color: white;
    margin-bottom: 24px;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.cta-description {
    font-size: 20px;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 50px;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta {
    padding: 18px 36px;
    border-radius: 12px;
    font-size: 17px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-cta-primary {
    background: white;
    color: var(--primary-blue);
    box-shadow: 0 8px 24px rgba(255, 255, 255, 0.2);
}

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(255, 255, 255, 0.3);
}

.btn-cta-secondary {
    background: transparent;
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.4);
}

.btn-cta-secondary:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: white;
    backdrop-filter: blur(10px);
}

.view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    background: var(--primary-blue);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-top: 50px;
}

.view-all-btn:hover {
    background: var(--primary-blue-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* ANIMATIONS */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE DESIGN */
@media (max-width: 1024px) {
    .hero-title {
        font-size: 48px;
    }
    
    .section-title {
        font-size: 38px;
    }
    
    .hero-stats {
        gap: 50px;
    }
}

@media (max-width: 768px) {
    .hero-section {
        padding: 80px 20px 100px;
    }
    
    .hero-title {
        font-size: 38px;
    }
    
    .hero-subtitle {
        font-size: 18px;
    }
    
    .hero-search {
        flex-direction: column;
        padding: 12px;
    }
    
    .hero-search button {
        width: 100%;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 40px;
        margin-top: 60px;
    }
    
    .section {
        padding: 70px 20px;
    }
    
    .section-title {
        font-size: 32px;
    }
    
    .cta-title {
        font-size: 36px;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .btn-cta {
        width: 100%;
        justify-content: center;
    }
    
    .features-grid,
    .jobs-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 32px;
    }
    
    .hero-stat-number {
        font-size: 42px;
    }
    
    .section-title {
        font-size: 28px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-badge">
            🇲🇦 Plateforme Officielle
        </div>
        
        <h1 class="hero-title">
            Trouvez Votre Carrière Dans<br>
            <span class="highlight">La Fonction Publique</span>
        </h1>
        
        <p class="hero-subtitle">
            Accédez en temps réel aux dernières offres d'emploi et concours<br>
            des administrations marocaines. Votre avenir commence ici.
        </p>
        
        <div class="hero-search-wrapper">
            <form action="<?php echo get_post_type_archive_link('jobs'); ?>" method="get" class="hero-search">
                <input type="text" 
                       name="s" 
                       placeholder="Rechercher un poste, une administration, un secteur..." 
                       aria-label="Rechercher des offres d'emploi">
                <button type="submit">🔍 Rechercher</button>
            </form>
        </div>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-number"><?php echo wp_count_posts('jobs')->publish; ?>+</span>
                <span class="hero-stat-label">Offres Disponibles</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-number">
                    <?php 
                    $today = new WP_Query(array(
                        'post_type' => 'jobs',
                        'date_query' => array(array('after' => 'today'))
                    ));
                    echo $today->post_count;
                    wp_reset_postdata();
                    ?>+
                </span>
                <span class="hero-stat-label">Nouvelles Aujourd'hui</span>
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
        <span class="section-tag">Nos Avantages</span>
        <h2 class="section-title">Pourquoi Nous Choisir ?</h2>
        <p class="section-subtitle">
            Des services conçus pour faciliter et accélérer votre recherche d'emploi public
        </p>
    </div>
    
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3 class="feature-title">Mises à Jour en Temps Réel</h3>
            <p class="feature-description">
                Recevez les dernières offres d'emploi instantanément dès leur publication officielle par les administrations.
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">🎯</div>
            <h3 class="feature-title">Filtres Intelligents</h3>
            <p class="feature-description">
                Trouvez rapidement les opportunités qui correspondent à votre profil grâce à nos filtres avancés et précis.
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">💎</div>
            <h3 class="feature-title">100% Gratuit</h3>
            <p class="feature-description">
                Accédez à toutes les fonctionnalités premium sans frais cachés, sans inscription obligatoire.
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">🔔</div>
            <h3 class="feature-title">Alertes Personnalisées</h3>
            <p class="feature-description">
                Soyez notifié instantanément par email des nouvelles offres correspondant parfaitement à vos critères.
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3 class="feature-title">Documents Officiels</h3>
            <p class="feature-description">
                Téléchargez directement les arrêtés, avis de concours et documents administratifs authentiques.
            </p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">💼</div>
            <h3 class="feature-title">Guide Complet</h3>
            <p class="feature-description">
                Bénéficiez de conseils d'experts et de ressources pratiques pour maximiser vos chances de réussite.
            </p>
        </div>
    </div>
</section>

<!-- LATEST JOBS SECTION -->
<section class="section latest-jobs">
    <div class="section-header">
        <span class="section-tag">Opportunités</span>
        <h2 class="section-title">Dernières Offres d'Emploi</h2>
        <p class="section-subtitle">
            Découvrez les opportunités les plus récentes dans la fonction publique
        </p>
    </div>
    
    <div class="jobs-grid">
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
                
                <h3 class="job-card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                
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
                            <span><strong><?php echo esc_html($positions); ?></strong> postes disponibles</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($deadline): ?>
                        <div class="meta-item">
                            <span class="meta-icon">⏰</span>
                            <span>Date limite: <strong><?php echo esc_html($deadline); ?></strong></span>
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
        else:
        ?>
            <p style="text-align: center; grid-column: 1/-1; color: var(--slate);">
                Aucune offre d'emploi disponible pour le moment. Revenez bientôt!
            </p>
        <?php endif; ?>
    </div>
    
    <div style="text-align: center;">
        <a href="<?php echo get_post_type_archive_link('jobs'); ?>" class="view-all-btn">
            Voir Toutes les Offres
            <span>→</span>
        </a>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="cta-content">
        <h2 class="cta-title">Prêt à Démarrer Votre Carrière ?</h2>
        <p class="cta-description">
            Explorez des centaines d'opportunités dans la fonction publique marocaine<br>
            et trouvez le poste qui correspond parfaitement à vos ambitions
        </p>
        <div class="cta-buttons">
            <a href="<?php echo get_post_type_archive_link('jobs'); ?>" class="btn-cta btn-cta-primary">
                🔍 Explorer les Offres
            </a>
            <a href="<?php echo home_url('/guide-concours'); ?>" class="btn-cta btn-cta-secondary">
                📚 Guide des Concours
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>