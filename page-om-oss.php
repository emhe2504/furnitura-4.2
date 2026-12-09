<?php get_header(); ?>

<main class="container">

    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <div id="about-starttext" class="roboto">
                <h1><?php the_title(); ?></h1>
            </div>

            <div class="about-content roboto">
                <?php the_content(); ?>
            </div>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>