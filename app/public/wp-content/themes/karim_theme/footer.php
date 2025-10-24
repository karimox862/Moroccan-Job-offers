<?php
/**
 * Modern Footer Template
 * Save as: footer.php in your theme folder
 */
?>

</main><!-- Close main content opened in header -->

<style>
.site-footer {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    color: #e2e8f0;
    margin-top: 80px;
}

.footer-main {
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 20px 40px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 50px;
}

.footer-widget {
    
}

.footer-widget h3 {
    color: white;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 12px;
}

.footer-widget h3:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

.footer-about p {
    line-height: 1.8;
    margin-bottom: 20px;
    color: #cbd5e1;
}

.footer-social {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    color: white;
    text-decoration: none;
    font-size: 20px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.social-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.footer-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-menu li {
    margin-bottom: 12px;
}

.footer-menu a {
    color: #cbd5e1;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    padding: 8px 0;
}

.footer-menu a:before {
    content: '→';
    color: #667eea;
    font-weight: bold;
    transition: transform 0.3s ease;
}

.footer-menu a:hover {
    color: white;
    padding-left: 8px;
}

.footer-menu a:hover:before {
    transform: translateX(4px);
}

.footer-contact-info {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-contact-info li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
    color: #cbd5e1;
    line-height: 1.6;
}

.footer-contact-info i {
    font-size: 18px;
    margin-top: 2px;
    flex-shrink: 0;
}

.footer-newsletter {
    margin-top: 20px;
}

.newsletter-form {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.newsletter-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
    color: white;
    font-size: 14px;
    transition: all 0.3s ease;
}

.newsletter-input:focus {
    outline: none;
    border-color: #667eea;
    background: rgba(255,255,255,0.1);
}

.newsletter-input::placeholder {
    color: #94a3b8;
}

.newsletter-btn {
    padding: 12px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.footer-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 20px;
}

.stat-box {
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.1);
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: white;
    display: block;
    margin-bottom: 5px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 12px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 30px 20px;
}

.footer-bottom-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-copyright {
    color: #94a3b8;
    font-size: 14px;
}

.footer-links {
    display: flex;
    gap: 25px;
}

.footer-links a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: white;
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 100;
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

@media (max-width: 1024px) {
    .footer-main {
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
    }
}

@media (max-width: 640px) {
    .footer-main {
        grid-template-columns: 1fr;
        gap: 40px;
        padding: 40px 20px 30px;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .footer-links {
        flex-direction: column;
        gap: 12px;
    }
    
    .footer-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<footer class="site-footer">
    <div class="footer-main">
        
        <!-- About Widget -->
        <div class="footer-widget footer-about">
            <h3>À propos</h3>
            <p>
                Votre portail de référence pour découvrir les dernières opportunités d'emploi 
                dans la fonction publique marocaine. Restez informé des concours et recrutements 
                des différentes administrations.
            </p>
            
            <div class="footer-stats">
                <div class="stat-box">
                    <span class="stat-number"><?php echo wp_count_posts('jobs')->publish; ?></span>
                    <span class="stat-label">Offres actives</span>
                </div>
                <div class="stat-box">
                    <span class="stat-number">
                        <?php 
                        $week_jobs = new WP_Query(array(
                            'post_type' => 'jobs',
                            'date_query' => array(array('after' => '1 week ago'))
                        ));
                        echo $week_jobs->post_count;
                        ?>
                    </span>
                    <span class="stat-label">Cette semaine</span>
                </div>
            </div>
            
            <div class="footer-social">
                <a href="#" class="social-link" aria-label="Facebook">
                    <span>f</span>
                </a>
                <a href="#" class="social-link" aria-label="Twitter">
                    <span>𝕏</span>
                </a>
                <a href="#" class="social-link" aria-label="LinkedIn">
                    <span>in</span>
                </a>
                <a href="#" class="social-link" aria-label="Instagram">
                    <span>📷</span>
                </a>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="footer-widget">
            <h3>Liens rapides</h3>
            <ul class="footer-menu">
                <li><a href="<?php echo home_url('/'); ?>">Accueil</a></li>
                <li><a href="<?php echo get_post_type_archive_link('jobs'); ?>">Offres d'emploi</a></li>
                <li><a href="<?php echo home_url('/a-propos'); ?>">À propos</a></li>
                <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                <li><a href="<?php echo home_url('/faq'); ?>">FAQ</a></li>
            </ul>
        </div>
        
        <!-- Resources -->
        <div class="footer-widget">
            <h3>Ressources</h3>
            <ul class="footer-menu">
                <li><a href="<?php echo home_url('/guide-concours'); ?>">Guide des concours</a></li>
                <li><a href="<?php echo home_url('/comment-postuler'); ?>">Comment postuler</a></li>
                <li><a href="<?php echo home_url('/conseils'); ?>">Conseils carrière</a></li>
                <li><a href="<?php echo home_url('/politique-confidentialite'); ?>">Confidentialité</a></li>
                <li><a href="<?php echo home_url('/mentions-legales'); ?>">Mentions légales</a></li>
            </ul>
        </div>
        
        <!-- Contact Info -->
        <div class="footer-widget">
            <h3>Contact</h3>
            <ul class="footer-contact-info">
                <li>
                    <i>📍</i>
                    <span>Rabat, Maroc</span>
                </li>
                <li>
                    <i>📧</i>
                    <span>contact@emploipublic.ma</span>
                </li>
                <li>
                    <i>📞</i>
                    <span>+212 5XX-XXXXXX</span>
                </li>
            </ul>
            
            <div class="footer-newsletter">
                <p style="color: #cbd5e1; font-size: 14px; margin-bottom: 10px;">
                    📬 Recevez les nouvelles offres
                </p>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" 
                           class="newsletter-input" 
                           placeholder="Votre email"
                           required>
                    <button type="submit" class="newsletter-btn">
                        →
                    </button>
                </form>
            </div>
        </div>
        
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <div class="footer-copyright">
                <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tous droits réservés.</p>
            </div>
            <div class="footer-links">
                <a href="<?php echo home_url('/politique-confidentialite'); ?>">Confidentialité</a>
                <a href="<?php echo home_url('/mentions-legales'); ?>">Mentions légales</a>
                <a href="<?php echo home_url('/cookies'); ?>">Cookies</a>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button class="back-to-top" id="back-to-top" aria-label="Retour en haut">
    ↑
</button>

<script>
// Back to top functionality
document.addEventListener('DOMContentLoaded', function() {
    const backToTop = document.getElementById('back-to-top');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    });
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Newsletter form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const input = this.querySelector('.newsletter-input');
            if (input.value) {
                alert('✅ Merci! Vous serez notifié des nouvelles offres.');
                input.value = '';
            }
        });
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>