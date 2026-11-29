<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Pack Premium RH — Découverte', "Le Pack Premium RH NexRaiz réunit les quatre accompagnements (Assistance, Classic, Booster, Wellbeing) autour de votre parcours professionnel.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<div id="pack-world"></div>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/app.js"></script>
<script src="marquete/pack-journey.js"></script>
<script>
(function () {
    document.getElementById('pack-world').innerHTML = `<div class="pack-nav"><a href="index.php#accompagnements">Tous les accompagnements</a></div>
    <section class="section premium-hero"><span class="eyebrow">PACK PREMIUM RH</span><h1>Votre parcours,<br>dans toutes ses dimensions.</h1><p>Assistance, candidature, évolution et équilibre : explorez les quatre univers pour préparer un accompagnement global.</p><a class="btn" href="contact.php">Préparer mon premier échange</a></section>
    <section class="section"><h2>Choisissez votre point de départ.</h2><div class="wb-grid">${packs.slice(0, 4).map((p, i) => resourceCard(p.name.toUpperCase(), 'Ressources gratuites', p.promise, 'Outils, exercices, podcasts et films animés.', `window.location.href='${p.url}'`, 'Explorer cet univers')).join('')}</div></section>
    <section class="section"><h2>Les histoires NexRaiz.</h2><div class="wb-grid">${filmCatalog.map((f, i) => resourceCard('FILM ANIMÉ AVEC SON', 'Lecture continue', f.title, 'Une histoire concrète à regarder et écouter.', `playFilm(${i})`, 'Regarder')).join('')}</div></section>
    <section class="section wb-detail-panel"><h2>Un accompagnement global.</h2><ul>${packs[4].items.map(x => `<li>${x}</li>`).join('')}</ul><p>Le tarif, les séances, la durée et les intervenants seront précisés avec vous, selon la combinaison de packs qui correspond à votre situation.</p><a class="btn" href="contact.php">Parler de mon projet à NexRaiz</a></section>`;
})();
</script>
<?php render_footer(); ?>
