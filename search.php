<?php get_header(); ?>

<main class="container">

    <section class="search-results roboto">

        <h1>
            Sökresultat för: <?php echo esc_html(get_search_query()); ?>
        </h1>

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article class="search-result">

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                </article>

            <?php endwhile; ?>

        <?php else : ?>

            <p>Inga sökresultat hittades.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>