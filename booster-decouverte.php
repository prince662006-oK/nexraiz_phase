<?php
require __DIR__ . '/includes/bootstrap.php';

// Identité visuelle (même palette que le Pack Assistance, maquette
// "Cabinet d'excellence" fournie par la patronne) : bleu marine #13203F
// (fonds sombres), bleu NexRaiz #2563EB (identique au bouton "Commencer"),
// jaune or #FFC700 (accents), jaune or foncé #8A6D00 (texte sur fond
// clair), fond de page #F8F9FF, texte #0B1C30, texte secondaire #444653.

$volets = [
    ['titre' => 'Accélérateur Carrière', 'texte' => "Pour les professionnel·les prêt·es à se repositionner et décrocher un poste clé.", 'liste' => ['Direction et positionnement stratégique', 'CV, LinkedIn et discours d\'entretien', 'Stratégie de visibilité et réseau', 'Suivi régulier de votre progression'], 'photo' => 'img1_booster/professional_corporate_meeting_in_tech_and_data_analysis_two_professionals.png'],
    ['titre' => 'Branding & Positionnement', 'texte' => 'Des supports soignés pour des opportunités à forts enjeux.', 'liste' => ['CV et profil LinkedIn retravaillés', 'Lettres de motivation ciblées', 'Mise en valeur de votre parcours réel', 'Cohérence entre vos supports'], 'photo' => 'img1_booster/corporate_portrait_and_discussion_two_executive_colleagues_a_business_woman_in.png'],
    ['titre' => 'Leadership', 'texte' => 'Pour communiquer avec plus d\'autorité et fédérer une équipe.', 'liste' => ['Présence et communication', 'Gestion des parties prenantes', 'Préparation aux conversations difficiles', 'Plan de développement personnel'], 'photo' => 'img1_booster/corporate_workshop_and_hr_strategy_meeting_a_dynamic_team_of_diverse_business.png'],
    ['titre' => 'Coaching individuel', 'texte' => 'Un accompagnement continu à chaque étape clé de votre parcours.', 'liste' => ['Espace confidentiel et à votre rythme', 'Stratégie adaptée à votre situation', 'Priorisation de vos objectifs', 'Consultant dédié tout au long du pack'], 'photo' => 'img1_booster/high_end_corporate_professional_photography_two_cheerful_colleagues_or_career.png'],
];

$ressourcesBooster = [
    ['titre' => 'Guide de rebond professionnel', 'texte' => 'Les repères essentiels pour avancer avec méthode après une transition.', 'photo' => "img1_booster/Capture d'écran 2026-11-21 143225.png", 'fichier' => 'guide-rebond-professionnel.txt'],
    ['titre' => 'Guide express CV & LinkedIn', 'texte' => 'Des conseils concrets pour actualiser votre CV et votre profil.', 'photo' => "img1_booster/Capture d'écran 2026-11-21 143247.png", 'fichier' => 'guide-cv-linkedin.txt'],
];

$etapesBooster = [
    ['titre' => 'Échange stratégique', 'texte' => 'Nous clarifions votre objectif et construisons votre feuille de route.', 'icone' => 'explore'],
    ['titre' => 'Choix du plan d\'action', 'texte' => "Carrière, branding, leadership ou coaching : nous adaptons l'accompagnement à votre priorité.", 'icone' => 'route'],
    ['titre' => 'Mise en mouvement', 'texte' => 'Vous avancez avec structure, soutien et des priorités concrètes à chaque étape.', 'icone' => 'trending_up'],
];

$temoignagesBooster = [
    ['nom' => 'Marie-Claire Yao', 'role' => 'Responsable Marketing', 'texte' => "Le Pack Booster m'a aidée à clarifier mon positionnement et à structurer ma recherche. J'ai décroché un poste qui me correspond vraiment."],
    ['nom' => 'Boateng Kouadio', 'role' => 'Chef de projet', 'texte' => "Un accompagnement sérieux et humain. Mon CV et mon profil LinkedIn ont enfin la même histoire à raconter."],
    ['nom' => 'Ange Touré', 'role' => 'Manager commercial', 'texte' => "J'ai gagné en confiance pour mener mes équipes et préparer mes échanges les plus importants."],
];

$faqBooster = [
    ['q' => 'Comment démarrer le Pack Booster ?', 'r' => "Vous commencez par un échange stratégique pour clarifier votre objectif. Vous repartez avec une feuille de route claire et une recommandation sur la suite de l'accompagnement."],
    ['q' => "Et si je ne sais pas encore ce qui me correspond le mieux ?", 'r' => "C'est précisément le rôle de l'échange stratégique initial : nous clarifions votre cap ensemble et adaptons l'accompagnement en conséquence."],
    ['q' => 'Dois-je avoir déjà préparé mon CV avant de commencer ?', 'r' => "Non. Nous commençons toujours par la stratégie. Une fois votre direction clarifiée, nous identifions les supports à créer ou à actualiser en priorité."],
    ['q' => 'Quel est le tarif du Pack Booster ?', 'r' => "Le Pack Booster est proposé à 150 000 FCFA, accompagnement complet inclus. Le détail est présenté lors de votre échange initial."],
];

render_head('Pack Booster — Découverte', "Le Pack Booster NexRaiz vous accompagne pour accélérer votre carrière : positionnement, branding, leadership et coaching individuel.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
main{overflow-x:hidden;}
main [class*="font-"]{font-family:'Poppins',Arial,sans-serif!important;}
.reveal-up,.reveal-scale,.reveal-left,.reveal-right{opacity:0;transition:opacity .7s cubic-bezier(.22,.61,.36,1),transform .7s cubic-bezier(.22,.61,.36,1);will-change:opacity,transform;}
.reveal-up{transform:translateY(24px);}
.reveal-scale{transform:scale(.94);}
.reveal-left{transform:translateX(-24px);}
.reveal-right{transform:translateX(24px);}
.reveal-up.is-visible,.reveal-scale.is-visible,.reveal-left.is-visible,.reveal-right.is-visible{opacity:1;transform:translate(0,0) scale(1);}
@media (prefers-reduced-motion:reduce){.reveal-up,.reveal-scale,.reveal-left,.reveal-right{transition:none;opacity:1;transform:none;}}
@keyframes bst-pulse{0%,100%{box-shadow:0 0 0 0 rgba(255,199,0,.4);}50%{box-shadow:0 0 0 7px rgba(255,199,0,0);}}
.bst-pulse{animation:bst-pulse 2.4s ease-in-out infinite;}
@media (prefers-reduced-motion:reduce){.bst-pulse{animation:none;}}
</style>
<main class="flex flex-col relative w-full pt-16 pb-space-4xl md:pb-space-2xl bg-[#F8F9FF] min-h-[calc(100vh-5rem)]">

<!-- HERO -->
<section class="growth relative w-full overflow-hidden bg-[#FDF6E9]">
  <div class="relative z-10 max-w-6xl mx-auto px-gutter-mobile lg:px-gutter-desktop py-space-2xl grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-space-xl items-center">
    <div class="reveal-left is-visible flex flex-col items-start gap-space-sm">
      <nav aria-label="Fil d'ariane" class="flex items-center gap-space-2xs font-body-sm text-body-sm text-[#8A6D00] flex-wrap">
        <a href="index.php#accompagnements" class="hover:text-[#13203F] transition-colors">Nos Packs</a>
        <span class="material-symbols-outlined text-[16px] text-[#8A6D00]/50">chevron_right</span>
        <span class="text-[#13203F] font-semibold">Pack Booster</span>
      </nav>
      <span class="font-label-md text-[11px] uppercase tracking-widest text-[#8A6D00] font-bold">NexRaiz · Pack Booster RH</span>
      <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-[#0B1C30] font-bold tracking-tight">La suite de votre parcours se prépare maintenant.</h1>
      <p class="font-body-md text-body-md text-[#444653] max-w-xl text-justify">
        Évolution, mobilité, reconversion ou prise de fonction : clarifiez votre direction et préparez votre prochaine étape professionnelle.
      </p>
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-md pt-space-sm">
        <a href="<?php echo htmlspecialchars(step_url(2, 'booster')); ?>" class="inline-flex items-center justify-center px-space-lg py-3.5 rounded-lg bg-[#13203F] text-white font-label-lg text-label-lg font-semibold shadow-lg hover:bg-[#1E3650] hover:-translate-y-0.5 transition-all">
          Préparer ma prochaine étape <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
      </div>
      <button type="button" onclick="document.getElementById('pack-mini-resources').scrollIntoView({behavior:'smooth'})" class="font-label-md text-[13px] text-[#8A6D00] underline underline-offset-4 hover:text-[#13203F] transition-colors bg-transparent border-0 p-0 cursor-pointer">
        Essayer les outils gratuits
      </button>
      <span class="font-label-md text-[12px] text-[#8A6D00]">Évolution · Mobilité · Reconversion</span>
    </div>
    <div class="world-art" aria-hidden="true">
      <div class="growth-arrow">↗</div>
      <div class="stair s1">01 · Clarifier</div>
      <div class="stair s2">02 · Explorer</div>
      <div class="stair s3">03 · Avancer</div>
    </div>
  </div>
</section>

<?php render_stepper('booster', 1); ?>

<!-- Échange stratégique -->
<section class="w-full bg-[#EFF4FF] py-space-2xl px-gutter-mobile lg:px-gutter-desktop" id="echange-strategique">
  <div class="w-full max-w-6xl mx-auto text-center">
    <span class="font-label-md text-label-md uppercase tracking-widest text-[#8A6D00] font-bold">Pack Booster RH · Première étape</span>
    <h2 class="font-display-lg text-display-lg-mobile md:text-display-lg text-[#0B1C30] font-bold mt-space-2xs">Commencez par un échange stratégique</h2>
    <p class="font-body-md text-body-md text-[#444653] italic mt-space-xs max-w-2xl mx-auto">
      Clarifiez votre positionnement et repartez avec un plan d'action concret.
    </p>
  </div>
  <div class="max-w-6xl mx-auto mt-space-xl">
    <p class="text-center font-label-lg text-label-lg text-[#13203F] font-bold uppercase tracking-wider mb-space-lg">Au cours de votre échange</p>
    <div class="relative grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      <span class="hidden md:flex absolute top-14 left-[31%] text-[#8A6D00] material-symbols-outlined text-[28px]">arrow_forward</span>
      <span class="hidden md:flex absolute top-14 left-[64%] text-[#8A6D00] material-symbols-outlined text-[28px]">arrow_forward</span>
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col gap-space-xs">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#FFF4CC] text-[#8A6D00] font-label-lg text-label-lg font-bold">01</span>
          <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#EFF4FF] text-[#13203F] shrink-0"><span class="material-symbols-outlined text-[32px]">forum</span></span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold mt-space-2xs">Faire le point</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Clarifier votre situation, vos attentes et votre prochain objectif.</p>
      </div>
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col gap-space-xs" style="transition-delay:90ms">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#FFF4CC] text-[#8A6D00] font-label-lg text-label-lg font-bold">02</span>
          <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#EFF4FF] text-[#13203F] shrink-0"><span class="material-symbols-outlined text-[32px]">adjust</span></span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold mt-space-2xs">Affiner votre positionnement</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Mieux présenter votre parcours et préciser votre direction.</p>
      </div>
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col gap-space-xs" style="transition-delay:180ms">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-[#FFF4CC] text-[#8A6D00] font-label-lg text-label-lg font-bold">03</span>
          <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#EFF4FF] text-[#13203F] shrink-0"><span class="material-symbols-outlined text-[32px]">assignment_turned_in</span></span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold mt-space-2xs">Construire votre plan d'action</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Définir vos priorités et vos prochaines étapes.</p>
      </div>
    </div>
    <div class="reveal-up bg-[#13203F] rounded-xl p-space-lg lg:p-space-xl mt-space-lg flex flex-col md:flex-row gap-space-lg items-center justify-between">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-lg flex-grow">
        <div class="flex flex-col gap-space-2xs">
          <span class="inline-flex items-center gap-space-2xs font-label-md text-label-md text-white font-bold"><span class="material-symbols-outlined text-[#FFC700] text-[18px]">check_circle</span>Une synthèse claire</span>
          <p class="font-body-sm text-body-sm text-white/70">Votre cap et votre prochaine étape</p>
        </div>
        <div class="flex flex-col gap-space-2xs">
          <span class="inline-flex items-center gap-space-2xs font-label-md text-label-md text-white font-bold"><span class="material-symbols-outlined text-[#FFC700] text-[18px]">check_circle</span>Une feuille de route</span>
          <p class="font-body-sm text-body-sm text-white/70">Vos priorités et les actions à engager</p>
        </div>
        <div class="flex flex-col gap-space-2xs">
          <span class="inline-flex items-center gap-space-2xs font-label-md text-label-md text-white font-bold"><span class="material-symbols-outlined text-[#FFC700] text-[18px]">check_circle</span>Une recommandation sur mesure</span>
          <p class="font-body-sm text-body-sm text-white/70">La suite de votre accompagnement</p>
        </div>
      </div>
      <a href="<?php echo htmlspecialchars(step_url(2, 'booster')); ?>" class="shrink-0 inline-flex items-center justify-center px-space-lg py-3 rounded-lg bg-[#FFC700] text-[#13203F] font-label-lg text-label-lg font-semibold shadow-md hover:bg-[#E6B400] transition-all whitespace-nowrap">
        Réserver mon échange <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

<!-- Parcours / volets inclus -->
<section class="w-full bg-white py-space-2xl px-gutter-mobile lg:px-gutter-desktop" id="parcours">
  <div class="max-w-6xl mx-auto">
    <div class="text-center max-w-2xl mx-auto mb-space-xl">
      <span class="font-label-md text-label-md uppercase tracking-widest text-[#2563EB] font-bold">Quatre volets inclus</span>
      <h2 class="font-headline-lg text-headline-lg text-[#0B1C30] mt-space-2xs">Ce que couvre votre Pack Booster</h2>
      <p class="font-body-lg text-body-lg text-[#444653] mt-space-sm">
        Un seul pack, un accompagnement complet. Selon votre priorité, nous mettons l'accent sur l'un ou l'autre de ces quatre volets.
      </p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
      <?php foreach ($volets as $i => $v): ?>
      <div class="reveal-up bg-[#F8F9FF] rounded-xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col" style="transition-delay:<?php echo $i * 80; ?>ms">
        <div class="h-56 w-full overflow-hidden">
          <img src="<?php echo htmlspecialchars($v['photo']); ?>" alt="<?php echo htmlspecialchars($v['titre']); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
        </div>
        <div class="p-space-lg flex flex-col flex-grow gap-space-sm">
          <h3 class="font-headline-md text-headline-md text-[#13203F] font-bold"><?php echo htmlspecialchars($v['titre']); ?></h3>
          <p class="font-label-lg text-label-lg text-[#0B1C30] font-semibold"><?php echo htmlspecialchars($v['texte']); ?></p>
          <ul class="flex flex-col gap-space-2xs font-body-md text-body-md text-[#444653] pt-space-2xs">
            <?php foreach ($v['liste'] as $item): ?>
            <li class="flex items-center gap-space-xs"><span class="material-symbols-outlined text-[#FFC700] text-[18px]">arrow_right</span><?php echo htmlspecialchars($item); ?></li>
            <?php endforeach; ?>
          </ul>
          <span class="mt-auto pt-space-md inline-flex items-center gap-space-2xs font-label-md text-label-md text-[#2563EB] font-semibold"><span class="material-symbols-outlined text-[18px]">check_circle</span>Inclus dans votre Pack Booster</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-space-xl">
      <p class="font-title-md text-title-md text-[#0B1C30] mb-space-md">Vous hésitez sur la priorité à donner ? Démarrez par l'échange stratégique.</p>
      <a href="#echange-strategique" class="inline-flex items-center justify-center px-space-lg py-3.5 rounded-lg bg-[#FFC700] text-[#13203F] font-label-lg text-label-lg font-semibold shadow-md hover:bg-[#E6B400] hover:-translate-y-0.5 transition-all">
        Réserver mon échange stratégique
      </a>
    </div>
  </div>
</section>

<!-- Comment nous travaillons ensemble -->
<section class="relative w-full h-72 flex items-center justify-center overflow-hidden bg-[#1E3650]">
  <img src="img1_booster/corporate_workshop_and_hr_strategy_meeting_a_dynamic_team_of_diverse_business.png" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
  <div class="absolute inset-0 bg-[#13203F]/75"></div>
  <div class="relative z-10 text-center px-gutter-mobile">
    <h2 class="font-display-lg text-display-lg-mobile md:text-display-lg text-white font-bold">Comment nous travaillons ensemble</h2>
  </div>
</section>

<section class="w-full bg-white py-space-2xl px-gutter-mobile lg:px-gutter-desktop">
  <div class="max-w-5xl mx-auto">
    <div class="text-center mb-space-lg">
      <h3 class="font-headline-lg text-headline-lg text-[#0B1C30]">Une trajectoire simple et claire</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      <?php foreach ($etapesBooster as $i => $e): ?>
      <div class="reveal-up bg-[#EFF4FF] rounded-xl p-space-lg text-center flex flex-col items-center gap-space-sm shadow-sm" style="transition-delay:<?php echo $i * 90; ?>ms">
        <span class="w-14 h-14 rounded-full bg-[#13203F] text-white flex items-center justify-center"><span class="material-symbols-outlined text-[28px]"><?php echo $e['icone']; ?></span></span>
        <h4 class="font-headline-sm text-headline-sm text-[#13203F] font-bold">Étape <?php echo $i + 1; ?> : <?php echo htmlspecialchars($e['titre']); ?></h4>
        <p class="font-body-md text-body-md text-[#444653]"><?php echo htmlspecialchars($e['texte']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Méthode / philosophie -->
<section class="w-full bg-[#EFF4FF] py-space-2xl px-gutter-mobile lg:px-gutter-desktop">
  <div class="max-w-4xl mx-auto text-center flex flex-col gap-space-xs">
    <span class="font-label-md text-label-md uppercase tracking-widest text-[#8A6D00] font-bold">Notre approche</span>
    <h2 class="font-headline-lg text-headline-lg text-[#0B1C30] font-bold">La méthode NexRaiz Booster</h2>
    <p class="font-body-md text-body-md text-[#13203F] font-semibold italic">Là où le récit rencontre la stratégie et où le leadership prend forme.</p>
    <p class="font-body-md text-body-md text-[#444653] mt-space-2xs text-justify">
      Le Pack Booster s'appuie sur une approche qui allie positionnement de carrière, stratégie et préparation à la prise de parole. C'est ainsi que nous construisons votre clarté, renforçons votre message et préparons votre prochaine étape avec intention.
    </p>
  </div>
  <div class="max-w-5xl mx-auto mt-space-xl">
    <p class="text-center font-label-md text-label-md text-[#13203F] uppercase tracking-wider font-bold mb-space-lg">Trois piliers complémentaires</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col items-center text-center gap-space-xs">
        <span class="w-12 h-12 rounded-full bg-[#FFF4CC] text-[#8A6D00] flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">trending_up</span></span>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold">Positionnement de carrière</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Clarifiez votre parcours et la direction que vous souhaitez prendre.</p>
      </div>
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col items-center text-center gap-space-xs" style="transition-delay:90ms">
        <span class="w-12 h-12 rounded-full bg-[#FFF4CC] text-[#8A6D00] flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">route</span></span>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold">Stratégie</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Préparez votre prochaine étape avec intention.</p>
      </div>
      <div class="reveal-up bg-white rounded-xl p-space-lg shadow-sm flex flex-col items-center text-center gap-space-xs" style="transition-delay:180ms">
        <span class="w-12 h-12 rounded-full bg-[#FFF4CC] text-[#8A6D00] flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">campaign</span></span>
        <h3 class="font-headline-sm text-headline-sm text-[#0B1C30] font-bold">Préparation à la prise de parole</h3>
        <p class="font-body-sm text-body-sm text-[#444653]">Renforcez votre message et votre posture, avec clarté.</p>
      </div>
    </div>
    <p class="text-center font-body-sm text-body-sm text-[#8A6D00] font-semibold mt-space-lg">— Pour avancer avec clarté et intention.</p>
  </div>
</section>

<!-- Ressources gratuites -->
<section class="w-full bg-white py-space-2xl px-gutter-mobile lg:px-gutter-desktop">
  <div class="max-w-6xl mx-auto">
    <div class="text-center max-w-2xl mx-auto mb-space-xl">
      <h2 class="font-headline-lg text-headline-lg text-[#0B1C30]">Vos premières ressources</h2>
      <p class="font-body-lg text-body-lg text-[#444653] mt-space-2xs">Des guides gratuits pour avancer dès maintenant, à votre rythme.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      <?php foreach ($ressourcesBooster as $i => $r): ?>
      <div class="reveal-up bg-[#F8F9FF] rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm hover:shadow-md transition-all" style="transition-delay:<?php echo $i * 80; ?>ms">
        <div class="h-40 rounded-lg overflow-hidden bg-[#DCE9FF]">
          <img src="<?php echo htmlspecialchars($r['photo']); ?>" alt="<?php echo htmlspecialchars($r['titre']); ?>" class="w-full h-full object-cover">
        </div>
        <h3 class="font-title-md text-title-md text-[#0B1C30] font-bold"><?php echo htmlspecialchars($r['titre']); ?></h3>
        <p class="font-body-md text-body-md text-[#444653] flex-grow"><?php echo htmlspecialchars($r['texte']); ?></p>
        <a href="ressources-booster/<?php echo htmlspecialchars($r['fichier']); ?>" download class="inline-flex items-center justify-center gap-space-2xs px-space-md py-2.5 rounded-lg bg-[#FFC700] text-[#13203F] font-label-md text-label-md font-semibold hover:bg-[#E6B400] transition-all">
          <span class="material-symbols-outlined text-[18px]">download</span>Télécharger le guide
        </a>
      </div>
      <?php endforeach; ?>
      <div class="reveal-up bg-[#F8F9FF] rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm" style="transition-delay:160ms">
        <div class="h-40 rounded-lg overflow-hidden bg-[#DCE9FF]">
          <img src="img1_booster/Capture d'écran 2026-11-21 143311.png" alt="Scorecard de marque personnelle" class="w-full h-full object-cover">
        </div>
        <h3 class="font-title-md text-title-md text-[#0B1C30] font-bold">Scorecard de marque personnelle</h3>
        <p class="font-body-md text-body-md text-[#444653] flex-grow">Évaluez et renforcez votre présence professionnelle : visibilité, crédibilité, influence.</p>
        <span class="inline-flex items-center justify-center px-space-md py-2.5 rounded-lg bg-[#E5EEFF] text-[#444653] font-label-md text-label-md font-semibold">Bientôt disponible</span>
      </div>
    </div>
  </div>
</section>

<!-- Ressources gratuites : mini-test, podcast, film -->
<section class="w-full bg-white py-space-2xl px-gutter-mobile lg:px-gutter-desktop">
  <div class="max-w-6xl mx-auto">
    <div class="text-center max-w-2xl mx-auto mb-space-xl">
      <span class="font-label-md text-label-md uppercase tracking-widest text-[#8A6D00] font-bold">Pour commencer librement</span>
      <h2 class="font-headline-lg text-headline-lg text-[#0B1C30] mt-space-2xs">Un mini-test, un podcast, un film</h2>
    </div>
    <div class="wb-grid" id="pack-mini-resources"></div>
  </div>
</section>

<!-- Stats + témoignage -->
<section class="w-full bg-[#EFF4FF] py-space-2xl px-gutter-mobile lg:px-gutter-desktop">
  <div class="max-w-5xl mx-auto">
    <div class="text-center max-w-2xl mx-auto mb-space-xl">
      <h2 class="font-headline-lg text-headline-lg text-[#0B1C30]">Des résultats concrets. Un nouvel élan.</h2>
      <p class="font-body-lg text-body-lg text-[#444653] mt-space-2xs">
        [Chiffres clés NexRaiz à venir] — en attendant, voici ce que nos clients nous disent.
      </p>
    </div>
    <div class="bg-white rounded-xl p-space-lg lg:p-space-xl shadow-md relative">
      <div class="flex flex-col md:flex-row items-center gap-space-lg" id="bst-testimonial-content">
        <div class="w-24 h-24 rounded-full overflow-hidden shrink-0 shadow-md ring-4 ring-[#FFC700]/30">
          <img id="bst-testimonial-img" src="img1_booster/distinguished_executive_portrait_a_confident_warm_mature_c_level_black.png" alt="" class="w-full h-full object-cover">
        </div>
        <div class="flex flex-col gap-space-sm">
          <span class="text-[#FFC700] text-[16px]">★★★★★</span>
          <p class="font-body-lg text-body-lg text-[#0B1C30] italic" id="bst-testimonial-quote"></p>
          <div>
            <div class="font-title-md text-title-md text-[#13203F] font-bold" id="bst-testimonial-author"></div>
            <div class="font-body-sm text-body-sm text-[#444653]" id="bst-testimonial-role"></div>
          </div>
        </div>
      </div>
      <div class="flex items-center justify-end gap-space-xs mt-space-md">
        <button type="button" id="bst-prev" aria-label="Témoignage précédent" class="w-10 h-10 rounded-full bg-[#F8F9FF] text-[#13203F] hover:bg-[#13203F] hover:text-white flex items-center justify-center transition-all"><span class="material-symbols-outlined">arrow_back</span></button>
        <button type="button" id="bst-next" aria-label="Témoignage suivant" class="w-10 h-10 rounded-full bg-[#13203F] text-white hover:bg-[#2563EB] flex items-center justify-center transition-all"><span class="material-symbols-outlined">arrow_forward</span></button>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="w-full bg-white py-space-2xl px-gutter-mobile lg:px-gutter-desktop" id="faq">
  <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-2xl">
    <div class="lg:col-span-5 flex flex-col gap-space-sm">
      <h2 class="font-headline-lg text-headline-lg text-[#0B1C30]">Questions fréquentes</h2>
      <p class="font-body-md text-body-md text-[#444653]">
        Commencez par cette FAQ. Pour une recommandation personnalisée, réservez votre échange stratégique.
      </p>
      <div class="pt-space-2xs">
        <a href="#echange-strategique" class="inline-flex items-center justify-center px-space-lg py-3 rounded-lg bg-[#FFC700] text-[#13203F] font-label-md text-label-md font-semibold shadow-md hover:bg-[#E6B400] transition-all">
          Réserver mon échange stratégique
        </a>
      </div>
    </div>
    <div class="lg:col-span-7 flex flex-col gap-space-sm" id="bst-faq-accordion">
      <?php foreach ($faqBooster as $item): ?>
      <div class="bg-[#F8F9FF] rounded-xl p-space-md shadow-sm">
        <button type="button" class="bst-faq-toggle w-full flex items-center justify-between gap-space-sm text-left font-title-md text-title-md text-[#0B1C30] font-semibold" aria-expanded="false">
          <span><?php echo htmlspecialchars($item['q']); ?></span>
          <span class="material-symbols-outlined text-[#2563EB] transition-transform shrink-0">add</span>
        </button>
        <div class="bst-faq-content hidden pt-space-sm font-body-md text-body-md text-[#444653]">
          <?php echo htmlspecialchars($item['r']); ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
(function () {
  var cibles = document.querySelectorAll('.reveal-up, .reveal-scale, .reveal-left, .reveal-right');
  if ('IntersectionObserver' in window) {
    var observateur = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (entree) {
        if (entree.isIntersecting) {
          entree.target.classList.add('is-visible');
          observateur.unobserve(entree.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    cibles.forEach(function (el) { observateur.observe(el); });
  } else {
    cibles.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // FAQ
  document.querySelectorAll('.bst-faq-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var content = btn.nextElementSibling;
      var icon = btn.querySelector('.material-symbols-outlined');
      var isOpen = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!isOpen));
      content.classList.toggle('hidden');
      icon.textContent = isOpen ? 'add' : 'remove';
    });
  });

  // Témoignages
  var temoignages = <?php echo json_encode($temoignagesBooster, JSON_UNESCAPED_UNICODE); ?>;
  var indexCourant = 0;
  var quoteEl = document.getElementById('bst-testimonial-quote');
  var authorEl = document.getElementById('bst-testimonial-author');
  var roleEl = document.getElementById('bst-testimonial-role');

  function majTemoignage(i) {
    var t = temoignages[i];
    quoteEl.textContent = '« ' + t.texte + ' »';
    authorEl.textContent = t.nom;
    roleEl.textContent = t.role;
  }
  majTemoignage(0);

  document.getElementById('bst-prev').addEventListener('click', function () {
    indexCourant = (indexCourant - 1 + temoignages.length) % temoignages.length;
    majTemoignage(indexCourant);
  });
  document.getElementById('bst-next').addEventListener('click', function () {
    indexCourant = (indexCourant + 1) % temoignages.length;
    majTemoignage(indexCourant);
  });
})();
</script>

<dialog id="modal">
  <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
  <div id="modalBody"></div>
</dialog>
<script src="marquete/pack-journey.js"></script>
<script>
document.getElementById('pack-mini-resources').innerHTML =
  resourceCard('QUESTIONNAIRE', '3 minutes', packContent[2].quizTitle, 'Trois questions pour organiser votre réflexion et choisir une première ressource.', 'packQuiz(2)', 'Commencer') +
  resourceCard('PODCAST · 2 VOIX', 'Environ 2 minutes', packPodcasts[4].title, 'Une capsule audio, voix féminine ou masculine, avec transcription.', 'packAudio(4)', 'Écouter') +
  resourceCard('FILM ANIMÉ AVEC SON', 'Lecture continue', filmCatalog[2].title, 'Une histoire fictive pour illustrer une prochaine étape.', 'playFilm(2)', 'Regarder le film');
</script>

<?php render_footer(); ?>
