<!doctype html>
<html lang="sv">

<!-- Sidhuvudets metadata, sidtitel, favicon och typsnitt. -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo wp_get_document_title(); ?></title>

    <link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/images/favicon.ico'); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Sirivennela&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <?php wp_head(); ?>
</head>

<body>

    <!-- Webbplatsens sidhuvud med logotyp, huvudmeny och sökfunktion. -->
    <header class="site-header">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="Furnitura">
        </a>

        <nav class="main-nav" aria-label="Huvudmeny">
            <?php wp_nav_menu(["theme_location" => "main-menu"]); ?>
        </nav>

        <!-- Visar sökfunktionen om widgetområdet har aktiva widgets. -->
        <div class="header-search">
            <?php
            if (is_active_sidebar("header-search")) {
                dynamic_sidebar("header-search");
            }
            ?>
        </div>

    </header>