
<?php

// Aktivera menyer
add_action("init", "register_my_menus");

function register_my_menus()
{
    register_nav_menus(
        array(
            "main-menu" => __("Huvudmeny")
        )
    );
}


// Aktivera dynamisk hero-bild
add_theme_support("custom-header", [
    "flex-width" => true,
    "flex-height" => true
]);


// Aktivera stöd för utvald bild
add_theme_support("post-thumbnails");


// Ladda CSS-filer
function furnitura_enqueue_styles()
{
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style("main-style", $theme_uri . "/css/main.css");
    wp_enqueue_style("header-style", $theme_uri . "/css/header.css");
    wp_enqueue_style("footer-style", $theme_uri . "/css/footer.css");
    wp_enqueue_style("products-style", $theme_uri . "/css/products.css");
    wp_enqueue_style("news-style", $theme_uri . "/css/news.css");
    wp_enqueue_style("about-style", $theme_uri . "/css/about.css");

    if (is_front_page()) {
        wp_enqueue_style("home-style", $theme_uri . "/css/home.css");
    }

    if (is_single()) {
        wp_enqueue_style("single-style", $theme_uri . "/css/single.css");
    }

    // Ladda CSS endast för standardmallen page.php
    if (is_page() && !is_front_page() && basename(get_page_template()) === "page.php") {
        wp_enqueue_style("page-style", $theme_uri . "/css/page.css");
    }
}

add_action("wp_enqueue_scripts", "furnitura_enqueue_styles");


// Registrera egen innehållstyp för produkter
function furnitura_register_products()
{
    register_post_type("product", [
        "labels" => [
            "name" => "Produkter",
            "singular_name" => "Produkt",
            "add_new_item" => "Lägg till ny produkt",
            "edit_item" => "Redigera produkt"
        ],
        "public" => true,
        "has_archive" => false,
        "menu_icon" => "dashicons-cart",
        "supports" => ["title", "editor", "thumbnail"],
        "show_in_rest" => true
    ]);
}

add_action("init", "furnitura_register_products");


// Registrera kategorier för produkter
function furnitura_register_product_categories()
{
    register_taxonomy("product_category", "product", [
        "labels" => [
            "name" => "Produktkategorier",
            "singular_name" => "Produktkategori",
            "add_new_item" => "Lägg till ny produktkategori"
        ],
        "hierarchical" => true,
        "show_in_rest" => true
    ]);
}

add_action("init", "furnitura_register_product_categories");
