<?php get_header(); ?>

<main class="container">

    <div id="main-hero">

        <?php
        if (get_header_image()) {
        ?>
            <img src="<?php echo esc_url(get_header_image()); ?>"
                alt="<?php echo esc_attr(get_bloginfo("name")); ?>">
        <?php
        }
        ?>

        <div id="hero-text">
            <h1 class="sirivennela">
                <?php echo esc_html(get_post_meta(get_queried_object_id(), 'hero_title', true)); ?>
            </h1>

            <p class="roboto">
                <?php echo esc_html(get_post_meta(get_queried_object_id(), 'hero_subtitle', true)); ?>
            </p>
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