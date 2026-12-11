<?php get_header(); ?>

<main class="container">

    <?php
    // Mall för visning av enskilda inlägg och produkter med rubrik, utvald bild och innehåll.
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <article class="single-entry <?php echo is_singular('product') ? 'single-product' : 'single-news'; ?> roboto">

                <h1><?php echo esc_html(get_the_title()); ?></h1>

                <?php the_post_thumbnail("large"); ?>

                <div class="article-text">
                    <?php the_content(); ?>
                </div>

            </article>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>