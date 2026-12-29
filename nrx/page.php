<?php
/**
 * Default page template. The Featured Image (if any) becomes a full-bleed tinted background.
 */
get_header();

while (have_posts()) :
    the_post();
    nrx_page_background();
    ?>
    <main id="content" class="site-main">
        <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
            <h1 class="entry-title screen-reader-text"><?php the_title(); ?></h1>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    </main>
    <?php
endwhile;

get_footer();
