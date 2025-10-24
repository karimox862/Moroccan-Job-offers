<?php
/**
 * Modern Header Template
 * Save as: header.php in your theme folder
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<style>
/* Header Styles */
.site-header {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    transition: all 0.3s ease;
}

.site-header.scrolled {
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
}

.top-bar {
    background: rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.top-bar-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: rgba(255,255,255,0.9);
}

.top-bar-left {
    display: flex;
    gap: 25px;
    align-items: center;
}

.top-bar-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.top-bar-item i {
    font-size: 14px;
}

.header-main {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.site-branding {
    display: flex;
    align-items: center;
    gap: 15px;
}

.site-logo {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.site-title-group {
    display: flex;
    flex-direction: column;
}

.site-title {
    font-size: 28px;
    font-weight: 800;
    color: white;
    text-decoration: none;
    line-height: 1;
    margin-bottom: 5px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.site-tagline {
    font-size: 13px;
    color: rgba(255,255,255,0.85);
    font-weight: 500;
}

.main-navigation {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 5px;
}

.nav-menu li {
    position: relative;
}

.nav-menu a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
}

.nav-menu a:hover,
.nav-menu .current-menu-item > a {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
}

.nav-menu a:before {
    content: '';
    position: absolute;
    bottom: 8px;
    left: 50%;
    transform: translateX(-50%) scaleX(0);
    width: 30px;
    height: 3px;
    background: white;
    border-radius: 2px;
    transition: transform 0.3s ease;
}

.nav-menu a:hover:before,
.nav-menu .current-menu-item > a:before {
    transform: translateX(-50%) scaleX(1);
}

.header-cta {
    display: flex;
    gap: 15px;
    align-items: center;
}

.btn-header {
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 2px solid transparent;
}

.btn-primary-header {
    background: white;
    color: #1e3c72;
    box-shadow: 0 4px 12px rgba(255,255,255,0.3);
}

.btn-primary-header:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,255,255,0.5);
}

.btn-outline-header {
    border-color: white;
    color: white;
}

.btn-outline-header:hover {
    background: white;
    color: #1e3c72;
}

.mobile-menu-toggle {
    display: none;
    background: rgba(255,255,255,0.2);
    border: 2px solid rgba(255,255,255,0.3);
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 24px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.mobile-menu-toggle:hover {
    background: rgba(255,255,255,0.3);
}

/* Mobile Menu */
.mobile-nav {
    display: none;
    position: fixed;
    top: 0;
    right: -100%;
    width: 300px;
    height: 100vh;
    background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
    box-shadow: -4px 0 20px rgba(0,0,0,0.3);
    padding: 80px 30px 30px;
    transition: right 0.3s ease;
    z-index: 999;
    overflow-y: auto;
}

.mobile-nav.active {
    right: 0;
}

.mobile-nav-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    font-size: 24px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.mobile-nav-close:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.mobile-nav .nav-menu {
    flex-direction: column;
    gap: 5px;
}

.mobile-nav .nav-menu a {
    padding: 15px 20px;
}

.mobile-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0,0,0,0.7);
    z-index: 998;
    backdrop-filter: blur(4px);
}

.mobile-overlay.active {
    display: block;
}

@media (max-width: 968px) {
    .main-navigation,
    .top-bar {
        display: none;
    }
    
    .mobile-menu-toggle {
        display: block;
    }
    
    .mobile-nav {
        display: block;
    }
    
    .site-title {
        font-size: 22px;
    }
    
    .header-main {
        padding: 15px 20px;
    }
}

@media (max-width: 640px) {
    .site-logo {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }
    
    .site-title {
        font-size: 18px;
    }
    
    .site-tagline {
        font-size: 11px;
    }
}
</style>

<header class="site-header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-content">
            <div class="top-bar-left">
                <div class="top-bar-item">
                    <i>📧</i>
                    <span>contact@emploipublic.ma</span>
                </div>
                <div class="top-bar-item">
                    <i>📞</i>
                    <span>+212 5XX-XXXXXX</span>
                </div>
            </div>
            <div class="top-bar-right">
                <div class="top-bar-item">
                    <i>🇲🇦</i>
                    <span>Royaume du Maroc</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Header -->
    <div class="header-main">
        <!-- Site Branding -->
        <div class="site-branding">
            <div class="site-logo">
                🇲🇦
            </div>
            <div class="site-title-group">
                <a href="<?php echo home_url('/'); ?>" class="site-title">
                    <?php bloginfo('name'); ?>
                </a>
                <span class="site-tagline">
                    <?php bloginfo('description'); ?>
                </span>
            </div>
        </div>
        
        <!-- Desktop Navigation -->
        <nav class="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class' => 'nav-menu',
                'container' => false,
                'fallback_cb' => function() {
                    echo '<ul class="nav-menu">
                        <li class="current-menu-item"><a href="' . home_url('/') . '">Accueil</a></li>
                        <li><a href="' . get_post_type_archive_link('jobs') . '">Offres d\'emploi</a></li>
                        <li><a href="' . home_url('/a-propos') . '">À propos</a></li>
                        <li><a href="' . home_url('/contact') . '">Contact</a></li>
                    </ul>';
                }
            ));
            ?>
            
            <div class="header-cta">
                <a href="<?php echo get_post_type_archive_link('jobs'); ?>" class="btn-header btn-primary-header">
                    🔍 Parcourir les offres
                </a>
            </div>
        </nav>
        
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" id="mobile-menu-toggle">
            ☰
        </button>
    </div>
</header>

<!-- Mobile Navigation -->
<div class="mobile-overlay" id="mobile-overlay"></div>
<nav class="mobile-nav" id="mobile-nav">
    <button class="mobile-nav-close" id="mobile-nav-close">✕</button>
    <?php
    wp_nav_menu(array(
        'theme_location' => 'primary',
        'menu_class' => 'nav-menu',
        'container' => false,
        'fallback_cb' => function() {
            echo '<ul class="nav-menu">
                <li><a href="' . home_url('/') . '">🏠 Accueil</a></li>
                <li><a href="' . get_post_type_archive_link('jobs') . '">💼 Offres d\'emploi</a></li>
                <li><a href="' . home_url('/a-propos') . '">ℹ️ À propos</a></li>
                <li><a href="' . home_url('/contact') . '">✉️ Contact</a></li>
            </ul>';
        }
    ));
    ?>
    <div style="margin-top: 30px;">
        <a href="<?php echo get_post_type_archive_link('jobs'); ?>" 
           class="btn-header btn-primary-header" 
           style="width: 100%; justify-content: center;">
            🔍 Parcourir les offres
        </a>
    </div>
</nav>

<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    const mobileOverlay = document.getElementById('mobile-overlay');
    const menuClose = document.getElementById('mobile-nav-close');
    
    function openMenu() {
        mobileNav.classList.add('active');
        mobileOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        mobileNav.classList.remove('active');
        mobileOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    if (menuToggle) {
        menuToggle.addEventListener('click', openMenu);
    }
    
    if (menuClose) {
        menuClose.addEventListener('click', closeMenu);
    }
    
    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', closeMenu);
    }
    
    // Header scroll effect
    const header = document.querySelector('.site-header');
    let lastScroll = 0;
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });
});
</script>

<main id="main-content" class="site-content"><?php // Close in footer.php ?>