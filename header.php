<!doctype html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furnitura</title>

    <link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/images/favicon.ico'); ?>">

    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/css/main.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/css/home.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/css/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/css/footer.css'); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Sirivennela&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <?php wp_head(); ?>
</head>

<body>

    <header class="site-header">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="Furnitura">
        </a>

        <nav class="main-nav" aria-label="Huvudmeny">
            <ul>
                <li>
                    <a class="roboto" href="<?php echo esc_url(home_url('/')); ?>">Startsida</a>
                </li>
                <li>
                    <a class="roboto" href="<?php echo esc_url(home_url('/produkter/')); ?>">Produkter</a>
                </li>
                <li>
                    <a class="roboto" href="<?php echo esc_url(home_url('/nyheter/')); ?>">Nyheter</a>
                </li>
                <li>
                    <a class="roboto" href="<?php echo esc_url(home_url('/om-oss/')); ?>">Om oss</a>
                </li>
            </ul>
        </nav>

    </header>
</body>

</html>