/* NexRaiz — contenu "univers découverte" du Pack Wellbeing (repris du site de
   référence fourni par la patronne), adapté pour la vraie page
   wellbeing-decouverte.php. Nécessite marquete/pack-journey.js (chargé avant
   ce fichier) pour nxModal(), nxSaveText(), wbGo(), coachSection(),
   testimonialSection(), resourceCard() et playFilm(). */

const wbResources = [
 {kind:'Évaluer',title:'Ma météo intérieure',time:'2 min',desc:'Énergie, disponibilité, équilibre : observez votre ressenti du moment.',action:'wbAssess(0)',icon:'◒'},
 {kind:'Évaluer',title:'Mon équilibre au travail',time:'3 min',desc:'Repérez ce qui vous aide à préserver des pauses et une fin de journée.',action:'wbAssess(1)',icon:'◐'},
 {kind:'Écouter',title:'Quand tout semble urgent',time:'Environ 2 min · 2 voix',desc:'Trois repères pour retrouver une priorité et un peu de marge.',action:'wbAudio(0)',icon:'♫'},
 {kind:'Écouter',title:'Fermer sa journée de travail',time:'Environ 2 min · 2 voix',desc:'Un rituel simple pour préparer la suite et marquer une transition.',action:'wbAudio(1)',icon:'♫'},
 {kind:'Écouter',title:'Poser une limite avec clarté',time:'Environ 2 min · 2 voix',desc:'Des formulations concrètes pour parler de votre disponibilité.',action:'wbAudio(2)',icon:'♫'},
 {kind:'Réfléchir',title:'Ce qui me pèse, ce qui m’aide',time:'3 min',desc:'Mettez vos pensées à plat et choisissez un petit pas réaliste.',action:'wbReflect(0)',icon:'✎'},
 {kind:'Réfléchir',title:'Une limite pour cette semaine',time:'3 min',desc:'Préparez une phrase que vous pourriez utiliser au quotidien.',action:'wbReflect(1)',icon:'✎'},
 {kind:'Regarder',title:'La journée de trop',time:'Film avec son',desc:'Une mini-histoire animée sur la surcharge et le choix d’une priorité.',action:'playFilm(3)',icon:'▷'},
 {kind:'Regarder',title:'Le travail reste au bureau',time:'Film avec son',desc:'Une mini-histoire animée pour imaginer une transition après le travail.',action:'playFilm(4)',icon:'▷'}
];
function wbFilter(kind, button) {
    document.querySelectorAll('.wb-filters button').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
    document.querySelectorAll('.wb-card').forEach(c => c.hidden = kind !== 'Tout' && c.dataset.kind !== kind);
}
const wbAssessment = [
 {title:'Ma météo intérieure',intro:'Aujourd’hui, où vous situez-vous ? Il n’y a pas de bonne ou de mauvaise réponse.',labels:['Mon énergie disponible','Ma capacité à me concentrer','Ma possibilité de faire une pause','Mon sentiment d’équilibre'],low:'Très faible',high:'Très élevée'},
 {title:'Mon équilibre au travail',intro:'Pensez à vos derniers jours de travail. Dans quelle mesure ces phrases vous correspondent-elles ?',labels:['Je repère mes priorités de la journée','Je peux prendre de courtes pauses','Je peux parler de ma charge de travail','Je parviens à terminer ma journée à une heure qui me convient','Je garde du temps pour ce qui compte en dehors du travail'],low:'Pas du tout',high:'Tout à fait'}
];
function wbAssess(i) {
    const a = wbAssessment[i];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">AUTOÉVALUATION · ${i ? '3' : '2'} MINUTES</span><h2>${a.title}</h2><p>${a.intro}</p><form onsubmit="event.preventDefault();wbAssessResult(${i},this)">${a.labels.map((l, j) => `<fieldset class="wb-scale"><legend>${l}</legend><div>${[1, 2, 3, 4, 5].map(v => `<label><input type="radio" name="q${j}" value="${v}" required><span>${v}</span></label>`).join('')}</div><small>${a.low}<span>${a.high}</span></small></fieldset>`).join('')}<button class="btn" type="submit">Voir mes repères</button></form><p class="notice">Outil de réflexion non clinique. Il n’évalue ni maladie ni risque médical. Aucune réponse n’est conservée.</p>`;
    nxModal();
}
function wbAssessResult(i, form) {
    const a = wbAssessment[i], data = new FormData(form), vals = a.labels.map((_, j) => Number(data.get('q' + j))), min = Math.min(...vals), max = Math.max(...vals);
    const priority = a.labels[vals.indexOf(min)], support = a.labels[vals.indexOf(max)];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">VOS RÉPONSES, EN UN REGARD</span><h2>Votre point de départ.</h2><p>Voici votre ressenti déclaré. Ces repères peuvent varier d’un jour à l’autre.</p><div class="wb-results">${a.labels.map((l, j) => `<div><span>${l}</span><strong>${vals[j]} / 5</strong><meter min="0" max="5" value="${vals[j]}" aria-label="${l}"></meter></div>`).join('')}</div><div class="wb-result-note"><h3>${min === max ? 'Des réponses au même niveau' : 'Une dimension à explorer'}</h3><p>${min === max ? 'Choisissez la dimension que vous avez le plus envie d’explorer aujourd’hui.' : `Votre note la plus basse concerne : « ${priority} ». Vous pouvez commencer par vous demander ce qui l’influence et quel petit changement serait possible.`}</p>${min !== max ? `<p>Votre repère le plus favorable aujourd’hui : « ${support} ».</p>` : ''}</div><p>Si vous souhaitez approfondir ces observations, le pack Wellbeing propose un accompagnement autour de votre équilibre et de vos besoins.</p><button class="back" onclick="wbAssess(${i})">Refaire le point</button><p class="notice">Il ne s’agit pas d’un score de santé ni d’un diagnostic. Aucune conclusion clinique n’est tirée de vos réponses.</p>`;
}
const wbScripts = [
 {title:'Quand tout semble urgent',text:`Quand les demandes s’accumulent, tout peut sembler aussi important. Avant d’accélérer, vous pouvez prendre un bref moment pour remettre de l’ordre. Premier repère : sortez les demandes de votre tête, notez les tâches en quelques mots. Deuxième repère : distinguez ce qui a une échéance précise, ce qui bloque quelqu’un et ce qui peut être discuté. Troisième repère : choisissez une action assez petite pour commencer. Pour aujourd’hui, retenez une question : quelle est la prochaine action réaliste, compte tenu de mon temps et de mes ressources ?`},
 {title:'Fermer sa journée de travail',text:`La journée de travail se termine, mais les pensées continuent parfois à tourner. Vous pouvez essayer un petit rituel pour marquer la transition. Commencez par noter où vous en êtes. Puis écrivez ce qui reste ouvert, avec une prochaine action précise. Choisissez ensuite une priorité pour votre reprise. Enfin, choisissez un geste de transition : marcher quelques minutes, changer de pièce, écouter une musique. Ce soir, quel petit geste pourrait vous aider à passer à autre chose ?`},
 {title:'Poser une limite avec clarté',text:`Poser une limite au travail peut être délicat. Avant de répondre à une nouvelle demande, regardez vos engagements actuels. Essayez de formuler votre réponse autour de trois éléments : la situation, votre disponibilité et une proposition. Ces phrases sont des pistes à adapter à votre rôle. Pour cette semaine, quelle disponibilité aimeriez-vous exprimer plus clairement ?`}
];
let wbVoice = 'feminine';
function wbAudio(i) {
    const s = wbScripts[i];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">LES PAUSES WELLBEING · PODCAST COURT</span><h2>${s.title}</h2><p class="wb-audio-note">Un temps pour vous, avec une narration française au rythme doux. Choisissez la voix qui vous accompagne.</p><div class="wb-voice-choice" role="group" aria-label="Choisir la voix"><button aria-pressed="${wbVoice === 'feminine'}" onclick="wbChooseVoice(${i},'feminine',this)">Voix féminine</button><button aria-pressed="${wbVoice === 'masculine'}" onclick="wbChooseVoice(${i},'masculine',this)">Voix masculine</button></div><audio id="wb-podcast" controls preload="metadata" src="marquete/audio/episode-${i + 1}-${wbVoice}.mp3" aria-label="Écouter ${s.title}"></audio><details class="wb-transcript"><summary>Lire la transcription</summary><p>Bienvenue dans les pauses Wellbeing de NexRaiz.</p>${s.text.split('\n').map(x => `<p>${x}</p>`).join('')}<p>Merci d’avoir pris ce temps pour vous.</p></details>`;
    nxModal();
}
function wbChooseVoice(i, voice, button) {
    wbVoice = voice;
    const player = document.getElementById('wb-podcast');
    player.pause();
    player.src = `marquete/audio/episode-${i + 1}-${voice}.mp3`;
    player.load();
    document.querySelectorAll('.wb-voice-choice button').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
}
const wbReflection = [{title:'Ce qui me pèse, ce qui m’aide',questions:['Qu’est-ce qui me prend le plus d’énergie en ce moment ?','Qu’est-ce qui m’aide déjà, même un peu ?','Quel petit changement réaliste aimerais-je essayer ?']},{title:'Une limite pour cette semaine',questions:['Dans quelle situation ai-je du mal à exprimer mes limites ?','Qu’est-ce qui serait réaliste pour moi dans cette situation ?','Quelle phrase simple pourrais-je préparer ?']}];
function wbReflect(i) {
    const r = wbReflection[i];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">CARNET DE RÉFLEXION · 3 MINUTES</span><h2>${r.title}</h2><p>Quelques mots suffisent. Cet espace est personnel : rien n’est envoyé ou enregistré.</p><form id="wb-journal">${r.questions.map((q, j) => `<label class="wb-journal-label">${q}<textarea name="note${j}" rows="3" maxlength="2000" placeholder="Je prends un instant pour écrire…"></textarea></label>`).join('')}</form><div class="wb-controls"><button class="btn" onclick="wbExport(${i})">Télécharger mes notes</button></div><p class="notice">Fermer cette fenêtre efface les notes. Téléchargez-les si vous souhaitez les garder sur votre appareil.</p>`;
    nxModal();
}
function wbExport(i) {
    const r = wbReflection[i], data = new FormData(document.getElementById('wb-journal'));
    nxSaveText('mes-notes-wellbeing.txt', r.title + '\n\n' + r.questions.map((q, j) => q + '\n' + data.get('note' + j)).join('\n\n'));
}
const wbNeeds = [
 {title:'Je me sens débordé',intro:'Remettre un peu d’ordre, sans chercher à tout résoudre d’un coup.',steps:[['1 · Observer','Faites le point sur votre équilibre au travail.','wbAssess(1)'],['2 · Écouter','Quand tout semble urgent : trois repères pour retrouver une priorité.','wbAudio(0)'],['3 · Poser ses idées','Identifiez ce qui vous pèse et ce qui vous aide.','wbReflect(0)']]},
 {title:'Je peine à déconnecter',intro:'Préparer une transition entre votre journée de travail et votre temps personnel.',steps:[['1 · Se reconnaître','Regardez « Le travail reste au bureau ».','playFilm(4)'],['2 · Essayer','Écoutez le rituel de fin de journée.','wbAudio(1)'],['3 · Préparer une limite','Trouvez une phrase qui respecte votre disponibilité.','wbReflect(1)']]},
 {title:'Je manque d’énergie',intro:'Observer votre ressenti et choisir un premier pas à votre portée.',steps:[['1 · Faire le point','Explorez votre météo intérieure.','wbAssess(0)'],['2 · Prendre du recul','Regardez « La journée de trop ».','playFilm(3)'],['3 · Identifier un appui','Notez ce qui vous aide déjà, même un peu.','wbReflect(0)']]}
];
function wbNeed(i) {
    const n = wbNeeds[i];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">VOTRE PARCOURS DÉCOUVERTE</span><h2>${n.title}</h2><p>${n.intro}</p><div class="wb-need-steps">${n.steps.map(([t, d, a]) => `<button onclick="${a}"><strong>${t}</strong><span>${d}</span><b>Ouvrir</b></button>`).join('')}</div><p class="notice">Vous pouvez suivre ces étapes dans l’ordre qui vous convient. Ce parcours est un point de départ, sans diagnostic.</p>`;
    nxModal();
}
const wbDays = [
 {title:'Prendre sa météo',desc:'Observer votre ressenti, sans vous juger.',time:'2 min',action:'wbAssess(0)',label:'Faire mon autoévaluation',question:'Quelle dimension mérite mon attention aujourd’hui ?'},
 {title:'Choisir une priorité',desc:'Donner une place à ce qui compte vraiment aujourd’hui.',time:'2 min',action:'wbAudio(0)',label:'Écouter le podcast',question:'Quelle prochaine action est réaliste avec mes moyens du jour ?'},
 {title:'Repérer ses appuis',desc:'Reconnaître ce qui vous aide déjà.',time:'3 min',action:'wbReflect(0)',label:'Ouvrir mon carnet',question:'Quel appui pourrais-je mobiliser cette semaine ?'},
 {title:'Préparer une limite',desc:'Exprimer votre disponibilité avec clarté.',time:'3 min',action:'wbReflect(1)',label:'Préparer ma phrase',question:'Quelle limite aimerais-je formuler simplement ?'},
 {title:'Créer sa transition',desc:'Choisir un petit rituel pour terminer la journée.',time:'2 min',action:'wbAudio(1)',label:'Écouter le podcast',question:'Quel geste vais-je garder pour les prochains jours ?'}
];
function wbDay(i) {
    const d = wbDays[i];
    document.getElementById('modalBody').innerHTML = `<span class="eyebrow">CINQ JOURS POUR MOI · JOUR ${i + 1} / 5</span><progress value="${i + 1}" max="5" aria-label="Jour du programme"></progress><h2>${d.title}</h2><p>${d.desc}</p><button class="btn" onclick="${d.action}">${d.label}</button><div class="wb-result-note"><h3>La question à garder</h3><p>${d.question}</p></div><p>Accordez-vous ${d.time}. Vous pouvez revenir à cette journée quand vous le souhaitez.</p><div class="wb-controls">${i > 0 ? `<button onclick="wbDay(${i - 1})">Jour précédent</button>` : ''}${i < 4 ? `<button onclick="wbDay(${i + 1})">Découvrir le jour ${i + 2}</button>` : ''}</div><p class="notice">Consultez les ressources à votre rythme. Le programme n’envoie pas de rappels et ne conserve pas votre progression.</p>`;
    nxModal();
}
function wbDownloadPlan() {
    nxSaveText('NexRaiz-5-jours-pour-moi.txt', 'NEXRAIZ — CINQ JOURS POUR MOI\nProgramme gratuit, à votre rythme\n\n' + wbDays.map((d, i) => `JOUR ${i + 1} — ${d.title} (${d.time})\n${d.desc}\n${d.question}`).join('\n\n'));
}
function wbHub() {
    return `<section class="wb-hub section" id="ressources-wellbeing"><div class="wb-head"><div><span class="eyebrow">L’ESPACE DÉCOUVERTE · ACCÈS LIBRE</span><h2>Un petit temps pour vous.<br>Une nouvelle façon d’avancer.</h2></div><p>Évaluez votre ressenti, écoutez un conseil, posez vos idées ou regardez une courte animation. Choisissez ce qui vous convient aujourd’hui.</p></div><div class="wb-filters" role="group" aria-label="Filtrer les ressources">${['Tout', 'Évaluer', 'Écouter', 'Réfléchir', 'Regarder'].map((x, i) => `<button aria-pressed="${i === 0}" onclick="wbFilter('${x}',this)">${x}</button>`).join('')}</div><div class="wb-grid">${wbResources.map(r => `<article class="wb-card" data-kind="${r.kind}"><div class="wb-thumbnail ${r.kind === 'Regarder' ? 'mini-scene' : ''}"><span>${r.icon}</span><small>${r.kind === 'Écouter' ? 'PODCAST · 2 VOIX' : r.kind === 'Regarder' ? 'FILM ANIMÉ AVEC SON' : r.kind === 'Évaluer' ? 'AUTOÉVALUATION' : 'CARNET PERSONNEL'}</small></div><div class="wb-card-copy"><span class="wb-duration">${r.time} · Accès libre</span><h3>${r.title}</h3><p>${r.desc}</p><button onclick="${r.action}">${r.kind} <span>→</span></button></div></article>`).join('')}</div><p class="wb-disclaimer">Les autoévaluations sont des repères de réflexion, sans valeur de diagnostic médical. Les réponses et notes ne sont pas enregistrées. Les podcasts sont proposés avec une voix de synthèse féminine ou masculine, au rythme doux. Leur transcription est également disponible.</p></section>`;
}
function renderWellbeingWorld(ctaUrl) {
    const el = document.getElementById('pack-world');
    if (!el) return;
    el.innerHTML = `<div class="pack-nav"><a href="index.php#accompagnements">Tous les accompagnements</a><div><a href="decouverte.php">Assistance RH</a><a href="classic-decouverte.php">Classic RH</a><a href="booster-decouverte.php">Booster RH</a><a href="wellbeing-decouverte.php" aria-current="page">Wellbeing</a></div></div>
    <section class="world-hero balance"><div class="world-copy"><span class="eyebrow">NEXRAIZ · PACK WELLBEING</span><h1>Un peu de recul. Une place pour vous.</h1><p>Stress, surcharge, énergie : prenez un temps pour comprendre ce qui pèse sur votre quotidien professionnel et retrouver vos priorités.</p><a class="btn" href="${ctaUrl}">Découvrir mon accompagnement</a><button class="text-link" onclick="wbGo('ressources-wellbeing')">Explorer les outils, audios et animations</button><div class="world-note">Équilibre · Stress · Énergie</div></div>
    <div class="world-art" aria-hidden="true"><div class="orb"></div><div class="orbit"></div><div class="balance-word">Prenez<br>votre temps.</div><div class="art-caption">REVENIR À L’ESSENTIEL</div></div></section>
    <nav class="wb-local-nav" aria-label="Explorer Wellbeing"><button onclick="wbGo('wb-needs')">Mon besoin</button><button onclick="wbGo('ressources-wellbeing')">Les ressources</button><button onclick="wbGo('wb-five-days')">5 jours pour moi</button><button onclick="wbGo('wb-pack-details')">Le pack</button><button onclick="wbGo('wb-team')">Nos coachs</button><button onclick="wbGo('wb-temoignages')">Témoignages</button><button onclick="wbGo('wb-faq')">Questions</button></nav>
    <section class="section wb-need-section" id="wb-needs"><span class="eyebrow">UN PARCOURS QUI PART DE VOUS</span><h2>Qu’est-ce qui compte<br>pour vous aujourd’hui ?</h2><div class="wb-need-cards">${wbNeeds.map((n, i) => `<button onclick="wbNeed(${i})"><span>0${i + 1}</span><h3>${n.title}</h3><p>${n.intro}</p><b>Explorer mon parcours</b></button>`).join('')}</div></section>
    ${wbHub()}
    <section class="section wb-five" id="wb-five-days"><div class="wb-five-heading"><div><span class="eyebrow">LE MINI-PARCOURS GRATUIT</span><h2>Cinq jours.<br>Quelques minutes.<br>Un temps pour vous.</h2><p>Une proposition chaque jour pour observer, choisir et essayer. Commencez quand vous le souhaitez, sans inscription.</p><span class="wb-pill">2 à 3 minutes par jour · À votre rythme</span></div><div class="wb-five-summary"><span>VOTRE FIL CONDUCTEUR</span><p>Observer · Prioriser · S’appuyer · Poser une limite · Déconnecter</p><button class="btn" onclick="wbDay(0)">Commencer le jour 1</button></div></div><div class="wb-days">${wbDays.map((d, i) => `<button onclick="wbDay(${i})"><small>JOUR ${i + 1} · ${d.time}</small><strong>${d.title}</strong><span>${d.desc}</span><b>Découvrir</b></button>`).join('')}</div><p class="wb-disclaimer">Tous les jours sont accessibles librement. Aucun e-mail automatique n’est envoyé. Les réponses ne sont pas conservées.</p><button class="back" onclick="wbDownloadPlan()">Télécharger le programme des cinq jours</button></section>
    <section class="section wb-details" id="wb-pack-details"><div><span class="eyebrow">LE PACK WELLBEING</span><h2>De la prise de recul<br>à vos habitudes<br>au quotidien.</h2><p>Un accompagnement individuel autour de la surcharge, du stress et de l’équilibre professionnel, pour identifier vos besoins et avancer avec des priorités réalistes.</p><a class="btn" href="${ctaUrl}">Préparer mon rendez-vous découverte</a></div><div class="wb-detail-panel"><h3>Les axes de l’accompagnement</h3><ul><li>Faire le point sur votre équilibre professionnel.</li><li>Identifier vos sources de stress et vos besoins.</li><li>Définir des priorités et des habitudes réalistes.</li></ul><dl><div><dt>Public</dt><dd>Particuliers souhaitant prendre du recul sur leur vie professionnelle.</dd></div><div><dt>Format</dt><dd>Accompagnement individuel. Modalités pratiques à préciser avant l’inscription.</dd></div><div><dt>Tarif</dt><dd>À communiquer avant tout engagement.</dd></div></dl><p class="wb-disclaimer">L’accompagnement présenté ne remplace pas un suivi médical ou psychologique.</p></div></section>
    <section class="section wb-compare"><span class="eyebrow">CHOISIR VOTRE PROCHAIN PAS</span><h2>Découvrir, puis approfondir.</h2><div class="wb-compare-grid"><article><small>ACCÈS LIBRE</small><h3>Votre espace découverte</h3><p>Explorer à votre rythme et identifier une première piste.</p><ul><li>Autoévaluations de réflexion</li><li>Podcasts et histoires animées</li><li>Carnets personnels et parcours de cinq jours</li></ul><button class="back" onclick="wbGo('ressources-wellbeing')">Explorer les ressources</button></article><article><small>ACCOMPAGNEMENT INDIVIDUEL</small><h3>Le pack Wellbeing</h3><p>Approfondir votre situation avec un accompagnement centré sur vos besoins.</p><ul><li>Faire le point sur votre équilibre</li><li>Identifier vos sources de stress et vos priorités</li><li>Construire des habitudes adaptées à votre quotidien</li></ul><a class="btn" href="${ctaUrl}">Préparer un premier échange</a></article></div></section>
    ${coachSection(3)}${testimonialSection('wb-temoignages')}
    <section class="section wb-faq" id="wb-faq"><div><span class="eyebrow">AVANT DE FAIRE LE PREMIER PAS</span><h2>Vos questions,<br>en toute simplicité.</h2></div><div>${[
     ['Les outils sont-ils gratuits ?', 'Les ressources de cet espace découverte et le mini-parcours de cinq jours sont accessibles librement, sans inscription. Le pack d’accompagnement est une offre distincte dont le tarif sera communiqué avant tout engagement.'],
     ['Dois-je terminer les exercices avant de prendre contact ?', 'Non. Vous pouvez découvrir directement le pack et commencer votre parcours réel sur NexRaiz. Les outils sont facultatifs.'],
     ['Mes réponses aux exercices sont-elles conservées ?', 'Les réponses et les notes saisies dans les outils de découverte ne sont ni envoyées à NexRaiz ni enregistrées par ces outils. Fermer un carnet efface son contenu. Vous pouvez télécharger vos notes sur votre appareil si vous souhaitez les garder.'],
     ['Combien coûte le pack et combien de séances comprend-il ?', 'Le tarif, le nombre de séances, leur durée et les modalités seront précisés avant l’inscription. Aucun paiement n’est demandé avant votre rendez-vous découverte.'],
     ['S’agit-il d’une thérapie ou d’un diagnostic médical ?', 'Non. Les ressources proposées sont des supports de réflexion sur le bien-être professionnel. Elles ne posent pas de diagnostic et ne remplacent pas un suivi médical ou psychologique.'],
     ['Puis-je choisir la voix des podcasts ?', 'Oui. Chaque podcast propose une narration de synthèse féminine et masculine. Sélectionnez votre voix puis lancez la lecture ; la transcription reste accessible.']
    ].map(([q, a]) => `<details><summary>${q}</summary><p>${a}</p></details>`).join('')}</div></section>
    <section class="wb-booking-banner"><span class="eyebrow">UN PREMIER ÉCHANGE, EN CONFIANCE</span><h2>Faisons de la place<br>à votre prochain pas.</h2><p>Préparez vos attentes et les questions que vous souhaitez poser à NexRaiz.</p><a class="btn" href="${ctaUrl}">Commencer mon parcours Wellbeing</a></section>`;
}
