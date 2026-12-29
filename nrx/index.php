<?php
/**
 * Fallback template (posts index, archives, search). The site is page-based, but keep this usable
 * in case news posts get added later.
 */
get_header();
?>
<main id="content" class="site-main">
    <div class="page-content entry-content">
        <?php if (is_home() && !is_front_page()) : ?>
            <h1><?php single_post_title(); ?></h1>
        <?php elseif (is_archive()) : ?>
            <?php the_archive_title('<h1>', '</h1>'); ?>
        <?php elseif (is_search()) : ?>
            <h1><?php printf(esc_html__('Search results for "%s"', 'nrx'), esc_html(get_search_query())); ?></h1>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-summary'); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="post-summary__date"><?php echo esc_html(get_the_date()); ?></p>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e('Nothing found.', 'nrx'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
