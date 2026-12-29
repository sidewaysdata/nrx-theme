<?php
/**
 * Homepage: full-height hero from the front page's Featured Image, then the page content.
 */
get_header();

while (have_posts()) :
    the_post();
    ?>
    <main id="content" class="site-main site-main--front">
        <?php if (has_post_thumbnail()) : ?>
            <section class="hero" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                <?php the_post_thumbnail('full', array('class' => 'hero__img', 'alt' => '', 'loading' => false, 'fetchpriority' => 'high', 'sizes' => '100vw')); ?>
            </section>
        <?php endif; ?>

        <div class="page-content entry-content">
            <?php the_content(); ?>
        </div>
    </main>
    <?php
endwhile;

get_footer();
