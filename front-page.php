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

        <article id="home-article">
            <h2 class="roboto">Inredning för hela livet</h2>

            <p class="roboto">
                Med en vision om hållbarhet för hela livet erbjuder Furnitura prisvärda möbler
                för alla tillfällen. I stället för att erbjuda massor av produktkategorier
                är vår idé att sälja exklusiva möbler inom ett fåtal utvalda kategorier.
                På så sätt kan vi förse våra kunder med inredning av hög kvalitet och till rimliga
                priser.
            </p>

            <h3 class="roboto">Hållbarhet</h3>

            <p class="roboto">
                För oss betyder hållbarhet att erbjuda möbler som håller hela livet. Stilfulla
                möbler som håller sig aktuella genom tiderna oavsett om trender svänger. All
                inredning hos Furnitura är designad att passa ihop oavsett om du väljer en
                soffa och en matta eller kanske en säng och en fåtölj.
            </p>

            <h3 class="roboto">Matchade priser och snabb leverans</h3>

            <p class="roboto">
                Vi håller ständig koll på prisutvecklingen och håller våra priser aktuella. Vi
                har ett antal möbler klara för leverans hela tiden, men vi tror inte på dagens
                snabba produktion. När vi märker att en möbel blir populär och säljer lite extra
                tillverkar vi fler upplagor. Detta för att minska onödig användning av material. Du
                behöver inte oroa dig för det! Vi håller ständing koll på antalet möbler i lager
                och du kan få dina möbler levererade inom några dagar från beställning.
            </p>
        </article>

        <picture>
            <source srcset="<?php echo esc_url(get_template_directory_uri() . '/images/dining.webp'); ?>" type="image/webp">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/dining.jpg'); ?>" alt="Ekfärgad matgrupp med vas på bordet">
        </picture>

    </div>

</main>

<?php get_footer(); ?>