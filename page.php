<?php get_header(); ?>

<!--Standardmall för vanliga WordPress-sidor som inte använder en egen sidmall -->
<main class="container">

    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <article class="roboto page-content">
                <h1><?php echo esc_html(get_the_title()); ?></h1>
                <?php the_content(); ?>
            </article>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>