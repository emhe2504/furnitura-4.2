<?php get_header(); ?>

<main class="container">

    <!-- Hämtar och visar sidans rubrik och innehåll från WordPress om innehåll finns -->
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <div id="about-starttext" class="roboto">
                <h1><?php echo esc_html(get_the_title()); ?></h1>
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