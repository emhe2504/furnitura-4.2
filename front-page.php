<!doctype html>
<html lang="sv">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Furnitura</title>

  <link rel="icon" href="/images/favicon.ico">
  <link rel="stylesheet" href="/src/css/home.css">
  <link rel="stylesheet" href="/src/css/main.css">
  <link rel="stylesheet" href="/src/css/header.css">
  <link rel="stylesheet" href="/src/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Sirivennela&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">

    <?php wp_head(); ?>
</head>

<body>

  <div id="header"></div>

  <main class="container">

    <div id="main-hero">

      <picture>
        <source srcset="/images/hero.webp" type="image/webp">
        <img src="/images/hero.jpg" alt="vardagsrum i bruna toner">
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
        <source srcset="/images/dining.webp" type="image/webp">
        <img src="/images/dining.jpg" alt="Ekfärgad matgrupp med vas på bordet">
      </picture>
    </div>

  </main>

  <div id="footer"></div>

  <script type="module" src="/src/js/main.js"></script>

  <?php wp_footer(); ?>
</body>

</html>