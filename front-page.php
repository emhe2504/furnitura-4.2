<?php get_header(); ?>

<main class="container">

    <div id="main-hero">

        <picture>
            <source srcset="<?php echo esc_url(get_template_directory_uri() . '/images/hero.webp'); ?>" type="image/webp">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/hero.jpg'); ?>" alt="Vardagsrum i bruna toner">
        </picture>

        <div id="hero-text">
            <h1 class="sirivennela">Furnitura</h1>
            <p class="roboto">Modern inredning för alla tillfällen</p>
        </div>

    </div>

    <div id="main-text">


        <article id="home-article" class="roboto">
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    the_content();
                }
            }
            ?>
        </article>

        <picture>
            <source srcset="<?php echo esc_url(get_template_directory_uri() . '/images/dining.webp'); ?>" type="image/webp">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/dining.jpg'); ?>" alt="Ekfärgad matgrupp med vas på bordet">
        </picture>

    </div>

</main>

<?php get_footer(); ?>