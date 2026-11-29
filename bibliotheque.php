<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Bibliothèque NexRaiz — Ressources gratuites', "Questionnaires, carnets, podcasts et films animés : toutes les ressources gratuites NexRaiz, classées par pack et par format.");
render_top_header('ressources');
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<section class="section library-head">
  <span class="eyebrow">LA BIBLIOTHÈQUE NEXRAIZ · ACCÈS LIBRE</span>
  <h1>Quelques minutes.<br>Un premier déclic.</h1>
  <p>Choisissez une ressource, sans compte et sans engagement.</p>
  <div class="filter-row" role="group" aria-label="Filtrer par pack" id="libraryPackFilters"></div>
  <div class="filter-row" role="group" aria-label="Filtrer par format" id="libraryTypeFilters"></div>
  <p id="libraryCount" role="status"></p>
  <div class="wb-grid" id="libraryCards"></div>
</section>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/app.js"></script>
<script src="marquete/pack-journey.js"></script>
<script src="marquete/wellbeing-journey.js"></script>
<script>
(function () {
    const resources = [];
    for (let i = 0; i < 3; i++) {
        const p = packContent[i];
        resources.push({ pack: i, type: 'outil', title: p.quizTitle, desc: 'Trois questions pour organiser votre réflexion.', action: `packQuiz(${i})` });
        resources.push({ pack: i, type: 'outil', title: 'Mes repères avant de commencer', desc: 'Une checklist pour préparer votre prochain pas.', action: `packCheck(${i})` });
        p.tools.forEach((t, j) => resources.push({ pack: i, type: 'outil', title: t.title, desc: 'Un carnet personnel avec notes téléchargeables.', action: `packJournal(${i},${j})` }));
        [0, 1].forEach(j => resources.push({ pack: i, type: 'audio', title: packPodcasts[i * 2 + j].title, desc: 'Voix féminine ou masculine, avec transcription.', action: `packAudio(${i * 2 + j})` }));
    }
    filmCatalog.forEach((f, i) => resources.push({ pack: i < 3 ? i : 3, type: 'video', title: f.title, desc: 'Un film animé 2D avec dialogues et sous-titres.', action: `playFilm(${i})`, poster: f.slug }));
    wbResources.filter(r => r.kind !== 'Regarder').forEach(r => resources.push({ pack: 3, type: r.kind === 'Écouter' ? 'audio' : 'outil', title: r.title, desc: r.desc, action: r.action }));

    let libraryPack = -1, libraryType = 'all';
    const packNames = packs.slice(0, 4).map(p => p.name);

    function drawFilters() {
        document.getElementById('libraryPackFilters').innerHTML = ['Tous les packs', ...packNames].map((x, j) => `<button aria-pressed="${libraryPack === j - 1}" onclick="window.nxLibFilterPack(${j - 1})">${x}</button>`).join('');
        document.getElementById('libraryTypeFilters').innerHTML = [['all', 'Tous les formats'], ['outil', 'Questionnaires et carnets'], ['audio', 'Podcasts'], ['video', 'Films animés']].map(([v, t]) => `<button aria-pressed="${libraryType === v}" onclick="window.nxLibFilterType('${v}')">${t}</button>`).join('');
    }
    function fillLibrary() {
        const list = resources.filter(r => (libraryPack < 0 || r.pack === libraryPack) && (libraryType === 'all' || r.type === libraryType));
        document.getElementById('libraryCount').textContent = list.length + ' ressources disponibles';
        document.getElementById('libraryCards').innerHTML = list.length ? list.map(r => `<article class="wb-card pack-resource">${r.poster ? `<img class="resource-poster" src="marquete/video/${r.poster}-poster.jpg" alt="Illustration du film ${r.title}">` : `<div class="wb-thumbnail"><small>${packNames[r.pack]}</small><span aria-hidden="true">${r.type === 'audio' ? '♫' : '✎'}</span></div>`}<div class="wb-card-copy"><small>${packNames[r.pack]} · ${r.type === 'audio' ? 'Podcast' : r.type === 'video' ? 'Film animé' : 'Outil gratuit'}</small><h3>${r.title}</h3><p>${r.desc}</p><button onclick='${r.action}'>${r.type === 'video' ? 'Regarder' : r.type === 'audio' ? 'Écouter' : 'Commencer'}</button></div></article>`).join('') : '<p>Aucune ressource dans ce format pour ce pack. Essayez un autre filtre.</p>';
    }
    window.nxLibFilterPack = function (j) { libraryPack = j; drawFilters(); fillLibrary(); };
    window.nxLibFilterType = function (t) { libraryType = t; drawFilters(); fillLibrary(); };
    drawFilters();
    fillLibrary();
})();
</script>
<?php render_footer(); ?>
