<?php get_header(); ?>

<main class="container">

    <h1 class="roboto">Vårt sortiment</h1>

    <!-- Soffor och fåtöljer -->
    <section>
        <h2 class="roboto">Soffor och fåtöljer</h2>

        <?php
        $args = [
            "post_type" => "product",
            "posts_per_page" => -1,
            "orderby" => "date",
            "order" => "ASC",
            "tax_query" => [
                [
                    "taxonomy" => "product_category",
                    "field" => "slug",
                    "terms" => "soffor-och-fatoljer"
                ]
            ]
        ];

        $products = new WP_Query($args);

        if ($products->have_posts()) {
        ?>
            <div class="product-grid">
                <?php
                while ($products->have_posts()) {
                    $products->the_post();
                ?>

                    <article class="product-card roboto">
                        <h3><?php the_title(); ?></h3>

                        <div class="product-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>

                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                    </article>

                <?php
                }
                ?>
            </div>
        <?php
            wp_reset_postdata();
        }
        ?>
    </section>

    <!-- Matgrupper -->
    <section>
        <h2 class="roboto">Matgrupper</h2>

        <?php
        $args = [
            "post_type" => "product",
            "posts_per_page" => -1,
            "orderby" => "date",
            "order" => "ASC",
            "tax_query" => [
                [
                    "taxonomy" => "product_category",
                    "field" => "slug",
                    "terms" => "matgrupper"
                ]
            ]
        ];

        $products = new WP_Query($args);

        if ($products->have_posts()) {
        ?>
            <div class="product-grid">
                <?php
                while ($products->have_posts()) {
                    $products->the_post();
                ?>

                    <article class="product-card roboto">
                        <h3><?php the_title(); ?></h3>

                        <div class="product-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>

                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                    </article>

                <?php
                }
                ?>
            </div>
        <?php
            wp_reset_postdata();
        }
        ?>
    </section>

    <!-- Soffbord -->
    <section>
        <h2 class="roboto">Soffbord</h2>

        <?php
        $args = [
            "post_type" => "product",
            "posts_per_page" => -1,
            "orderby" => "date",
            "order" => "ASC",
            "tax_query" => [
                [
                    "taxonomy" => "product_category",
                    "field" => "slug",
                    "terms" => "soffbord"
                ]
            ]
        ];

        $products = new WP_Query($args);

        if ($products->have_posts()) {
        ?>
            <div class="product-grid">
                <?php
                while ($products->have_posts()) {
                    $products->the_post();
                ?>

                    <article class="product-card roboto">
                        <h3><?php the_title(); ?></h3>

                        <div class="product-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>

                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                    </article>

                <?php
                }
                ?>
            </div>
        <?php
            wp_reset_postdata();
        }
        ?>
    </section>

    <!-- Mattor -->
    <section>
        <h2 class="roboto">Mattor</h2>

        <?php
        $args = [
            "post_type" => "product",
            "posts_per_page" => -1,
            "orderby" => "date",
            "order" => "ASC",
            "tax_query" => [
                [
                    "taxonomy" => "product_category",
                    "field" => "slug",
                    "terms" => "mattor"
                ]
            ]
        ];

        $products = new WP_Query($args);

        if ($products->have_posts()) {
        ?>
            <div class="product-grid">
                <?php
                while ($products->have_posts()) {
                    $products->the_post();
                ?>

                    <article class="product-card roboto">
                        <h3><?php the_title(); ?></h3>

                        <div class="product-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>

                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                    </article>

                <?php
                }
                ?>
            </div>
        <?php
            wp_reset_postdata();
        }
        ?>
    </section>

    <!-- Lampor -->
    <section>
        <h2 class="roboto">Lampor</h2>

        <?php
        $args = [
            "post_type" => "product",
            "posts_per_page" => -1,
            "orderby" => "date",
            "order" => "ASC",
            "tax_query" => [
                [
                    "taxonomy" => "product_category",
                    "field" => "slug",
                    "terms" => "lampor"
                ]
            ]
        ];

        $products = new WP_Query($args);

        if ($products->have_posts()) {
        ?>
            <div class="product-grid">
                <?php
                while ($products->have_posts()) {
                    $products->the_post();
                ?>

                    <article class="product-card roboto">
                        <h3><?php the_title(); ?></h3>

                        <div class="product-image lamp-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>

                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                    </article>

                <?php
                }
                ?>
            </div>
        <?php
            wp_reset_postdata();
        }
        ?>
    </section>

</main>

<?php get_footer(); ?>