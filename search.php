<?php get_header(); ?>

<main class="container">

    <!-- Skriver ut sökresultat utifrån sökfras -->
    <section class="search-results roboto">

        <h1>
            Sökresultat för: <?php echo esc_html(get_search_query()); ?>
        </h1>

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article class="search-result">

                    <h2>
                        <a href="<?php echo esc_url(get_permalink()); ?>">
                            <?php echo esc_html(get_the_title()); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                </article>

            <?php endwhile; ?>

        <?php else : ?>

            <!-- Om inga resultat hittades -->
            <p>Inga sökresultat hittades.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>