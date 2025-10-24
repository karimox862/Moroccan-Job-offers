<?php
/**
 * Template for displaying job archive/listing
 * Save this as: archive-jobs.php in your theme folder
 */

get_header(); ?>

<div class="jobs-archive-container">
    <header class="archive-header">
        <h1>Job Opportunities</h1>
        <p>Browse available positions from emploi-public.ma</p>
    </header>
    
    <div class="jobs-filters">
        <form method="get" class="filter-form">
            <input type="text" 
                   name="s" 
                   placeholder="Search jobs..." 
                   value="<?php echo get_search_query(); ?>"
                   class="search-input">
            <button type="submit" class="search-btn">Search</button>
        </form>
    </div>
    
    <div class="jobs-grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); 
                $organization = get_post_meta(get_the_ID(), 'organization', true);
                $location = get_post_meta(get_the_ID(), 'location', true);
                $deadline = get_post_meta(get_the_ID(), 'deadline', true);
            ?>
                
                <article class="job-card">
                    <h2 class="job-card-title">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    
                    <div class="job-card-meta">
                        <?php if ($organization): ?>
                            <span class="meta-org">🏢 <?php echo esc_html($organization); ?></span>
                        <?php endif; ?>
                        
                        <?php if ($location): ?>
                            <span class="meta-loc">📍 <?php echo esc_html($location); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($deadline): ?>
                        <div class="job-card-deadline">
                            ⏰ Deadline: <?php echo esc_html($deadline); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="job-card-footer">
                        <span class="job-date">Posted: <?php echo get_the_date(); ?></span>
                        <a href="<?php the_permalink(); ?>" class="view-details">
                            View Details →
                        </a>
                    </div>
                </article>
                
            <?php endwhile; ?>
            
            <div class="pagination">
                <?php 
                echo paginate_links(array(
                    'prev_text' => '← Previous',
                    'next_text' => 'Next →',
                )); 
                ?>
            </div>
            
        <?php else : ?>
            <div class="no-jobs">
                <h2>No jobs found</h2>
                <p>Check back later for new opportunities!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.jobs-archive-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.archive-header {
    text-align: center;
    margin-bottom: 40px;
}

.archive-header h1 {
    font-size: 42px;
    margin-bottom: 10px;
    color: #333;
}

.archive-header p {
    font-size: 18px;
    color: #666;
}

.jobs-filters {
    margin-bottom: 30px;
}

.filter-form {
    display: flex;
    gap: 10px;
    max-width: 600px;
    margin: 0 auto;
}

.search-input {
    flex: 1;
    padding: 12px 20px;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
}

.search-input:focus {
    outline: none;
    border-color: #0066cc;
}

.search-btn {
    padding: 12px 30px;
    background: #0066cc;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.search-btn:hover {
    background: #0052a3;
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.job-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 25px;
    transition: all 0.3s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.job-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.job-card-title {
    font-size: 20px;
    margin-bottom: 15px;
}

.job-card-title a {
    color: #333;
    text-decoration: none;
}

.job-card-title a:hover {
    color: #0066cc;
}

.job-card-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 12px;
    font-size: 14px;
    color: #666;
}

.job-card-deadline {
    background: #fff3cd;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 13px;
    margin-bottom: 15px;
    color: #856404;
}

.job-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.job-date {
    font-size: 13px;
    color: #999;
}

.view-details {
    color: #0066cc;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
}

.view-details:hover {
    text-decoration: underline;
}

.no-jobs {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.pagination {
    grid-column: 1 / -1;
    margin-top: 40px;
    text-align: center;
}

.pagination a,
.pagination span {
    display: inline-block;
    padding: 10px 15px;
    margin: 0 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
}

.pagination .current {
    background: #0066cc;
    color: white;
    border-color: #0066cc;
}

.pagination a:hover {
    background: #f8f9fa;
}

@media (max-width: 768px) {
    .jobs-grid {
        grid-template-columns: 1fr;
    }
    
    .archive-header h1 {
        font-size: 32px;
    }
    
    .filter-form {
        flex-direction: column;
    }
    
    .search-input,
    .search-btn {
        width: 100%;
    }
}
</style>

<?php get_footer(); ?>