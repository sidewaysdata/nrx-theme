<?php
/**
 * Single post.
 */
get_header();

while (have_posts()) :
    the_post();
    nrx_page_background();
    ?>
    <main id="content" class="site-main">
        <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
            <div class="entry-content">
                <h1 class="entry-title"><?php the_title(); ?></h1>
                <p class="post-summary__date"><?php echo esc_html(get_the_date()); ?></p>
                <?php the_content(); ?>
            </div>
        </article>
    </main>
    <?php
endwhile;

get_footer();
