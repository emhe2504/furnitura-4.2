<footer class="site-footer">

    <div class="footer-brand">
        <h2 class="roboto">Furnitura</h2>
        <p class="roboto">Tidlös inredning för hela livet.</p>
    </div>

    <!-- Sidfotsmeny med länkar till webbplatsens olika sidor och kontaktsektionen -->
    <nav class="footer-nav roboto" aria-label="Sidfot">
        <ul>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Startsida</a></li>
            <li><a href="<?php echo esc_url(home_url('/produkter/')); ?>">Produkter</a></li>
            <li><a href="<?php echo esc_url(home_url('/nyheter/')); ?>">Nyheter</a></li>
            <li><a href="<?php echo esc_url(home_url('/om-oss/')); ?>">Om oss</a></li>
            <li><a href="<?php echo esc_url(home_url('/om-oss/#contact-section')); ?>">Kontakt</a></li>
            <li><a href="<?php echo esc_url(home_url('/ai-redovisning/')); ?>">AI-redovisning</a></li>
        </ul>
    </nav>

    <!-- Visar aktuellt år automatiskt i sidfoten -->
    <p class="pictures roboto">Bilder: AI &amp; Pexels</p>
    <p class="copyright roboto">
        © <?php echo esc_html(date_i18n("Y")); ?> Furnitura
    </p>

</footer>

<?php wp_footer(); ?>

</body>

</html>