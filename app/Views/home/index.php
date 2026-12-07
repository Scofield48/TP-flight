<section class="home-hero" aria-labelledby="home-title">
    <img class="home-hero-image"
         src="<?= htmlspecialchars(\App\Core\VehicleImages::hero(), ENT_QUOTES, 'UTF-8') ?>"
         srcset="<?= htmlspecialchars(\App\Core\VehicleImages::heroSrcset(), ENT_QUOTES, 'UTF-8') ?>"
         sizes="100vw"
         alt="Voiture de démonstration photographiée dans un décor automobile haut de gamme"
         data-fallback-src="<?= htmlspecialchars(\App\Core\VehicleImages::fallback(), ENT_QUOTES, 'UTF-8') ?>"
         fetchpriority="high">
    <div class="home-hero-shade"></div>
    <div class="home-hero-content">
        <p class="eyebrow">Rent My Car <span>·</span> L’expérience automobile</p>
        <h1 id="home-title">La route vous appartient.</h1>
        <p>Découvrez une flotte soigneusement sélectionnée, pensée pour vos escapades, vos rendez-vous et vos grandes occasions.</p>
        <div class="actions">
            <a class="button button-light" href="/products">Explorer les véhicules</a>
            <a class="button button-glass" href="/login">Espace agence</a>
        </div>
        <div class="hero-points" aria-label="Les atouts RMC">
            <span>Une flotte variée</span><span>Des tarifs transparents</span><span>Un service attentif</span>
        </div>
    </div>
    <span class="hero-image-note">Photo de démonstration · <a href="https://unsplash.com/license" target="_blank" rel="noopener noreferrer">Licence Unsplash</a></span>
</section>

<section class="home-intro" aria-labelledby="intro-title">
    <div class="home-intro-copy">
        <p class="eyebrow">Votre prochain départ commence ici</p>
        <h2 id="intro-title">Le bon véhicule change tout.</h2>
        <p>Citadine agile, berline élégante ou SUV prêt pour l’aventure : parcourez notre sélection et trouvez le compagnon idéal de votre trajet.</p>
        <a class="text-link" href="/products">Voir toute la flotte <span aria-hidden="true">→</span></a>
    </div>
    <figure class="home-promo-figure">
        <img src="<?= htmlspecialchars(\App\Core\VehicleImages::promo(), ENT_QUOTES, 'UTF-8') ?>"
             alt="Berline de démonstration présentée dans un environnement urbain"
             loading="lazy"
             decoding="async"
             data-fallback-src="<?= htmlspecialchars(\App\Core\VehicleImages::fallback(), ENT_QUOTES, 'UTF-8') ?>">
        <figcaption>Une sélection pensée pour chaque trajet · Visuel Unsplash</figcaption>
    </figure>
</section>

<section class="home-benefits" aria-label="Pourquoi choisir RMC">
    <article><span class="benefit-number">01</span><h2>Choisissez librement</h2><p>Comparez les modèles et les tarifs de la flotte en un coup d’œil.</p></article>
    <article><span class="benefit-number">02</span><h2>Partez sereinement</h2><p>Une réservation claire, avec les dates et le coût calculés à l’avance.</p></article>
    <article><span class="benefit-number">03</span><h2>À chaque occasion</h2><p>Des véhicules adaptés aux déplacements quotidiens comme aux grands départs.</p></article>
</section>
