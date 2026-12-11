<?php get_header(); ?>

<main class="container">

    <div id="main-hero">

        <!-- Hämtar hero-bilden från WordPress anpassade headerbild -->
        <?php
        if (get_header_image()) {
        ?>
            <img src="<?php echo esc_url(get_header_image()); ?>"
                alt="<?php echo esc_attr(get_bloginfo("name")); ?>">
        <?php
        }
        ?>

        <!-- Hämtar hero-rubrik och underrubrik från anpassade fält i WordPress -->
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

        <!-- Hämtar och visar sidans innehåll från WordPress -->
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

        <!-- Hämtar och visar sidans utvalda bild -->
        <?php
        if (has_post_thumbnail()) {
            echo get_the_post_thumbnail(
                get_queried_object_id(),
                'full',
                ['alt' => 'Ekfärgad matgrupp med vas på bordet']
            );
        }
        ?>

    </div>

</main>

<?php get_footer(); ?>