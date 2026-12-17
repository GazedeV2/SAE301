/* =========================================================
   Tutoriel de la première publication (publier.php)
   Un voile gris couvre la page, un « trou » montre la zone
   expliquée, et une carte donne le texte de l'étape.
   Vu une fois (Terminer ou Passer) : il ne revient plus tout seul,
   mais le bouton « Comment publier mon tutoriel ? » le relance.
   ========================================================= */

const guide = document.getElementById('tutoGuide');
const boutonRelancer = document.querySelector('[data-tuto="relancer"]');
let declencheur = null; // bouton qui a ouvert le guide (le focus y revient à la fin)

// Les 6 étapes : la zone à montrer (null = aucune) et le texte
const ETAPES = [
  {
    zone: () => null,
    titre: 'Bienvenue !',
    texte: 'Publier ta construction se fait en 6 étapes. On te montre chaque zone du formulaire.',
  },
  {
    zone: () => [document.querySelector('.depot--nbt')],
    titre: 'Dépose ton fichier .nbt',
    texte: 'C’est grâce à lui qu’on affiche ta construction en 3D et qu’on remplit la liste des matériaux à ta place. Pour le récupérer dans Minecraft (édition Java) :',
    // Entre `…` : affiché comme du code (commande, dossier)
    liste: [
      'Dans un monde avec les commandes activées, tape `/give @s minecraft:structure_block`.',
      'Pose le bloc de structure, passe-le en mode « Sauvegarde » et donne un nom à ta construction.',
      'Règle la taille et la position pour englober ta construction (48 blocs de côté au maximum), puis clique sur « Sauvegarder ».',
      'Ton fichier .nbt se trouve dans `.minecraft/saves/<ton monde>/generated/minecraft/structures`.',
    ],
  },
  {
    zone: () => [document.getElementById('miniature').closest('.champ')],
    titre: 'Ajoute la miniature (obligatoire)',
    texte: 'Une capture de ta construction en entier, vue de loin. C’est l’image qui s’affiche sur ta carte dans la galerie et dans le carrousel de l’accueil.',
  },
  {
    zone: () => [document.getElementById('captures').closest('.champ')],
    titre: 'Ajoute tes autres captures',
    texte: 'Optionnel, pour mettre en scène ta construction.',
  },
  {
    // Du titre jusqu'au lien YouTube (étiquettes et champs)
    zone: () => ['titre', 'description', 'categorie', 'tempsEstime', 'lienVideo']
      .flatMap((id) => [document.getElementById(id), document.getElementById(id).closest('.champ')]),
    titre: 'Donne un nom et des infos',
    texte: 'Titre, description, catégorie et lien YouTube si tu en as un : ça aide les autres à trouver ta création.',
  },
  {
    zone: () => [document.querySelector('.publier__actions')],
    titre: 'Publie ou garde en brouillon',
    texte: 'Pas fini ? Enregistre en brouillon. Prêt ? Publie !',
  },
];

const MARGE = 8;     // espace entre la zone et le bord du trou
const ECART = 24;    // espace entre le trou et la carte

let etape = 0;

/* =========================================================
   Fonctions utilitaires
   ========================================================= */

// Le guide a-t-il déjà été vu avec ce compte ? (localStorage peut être bloqué)
function dejaVu() {
  try {
    return localStorage.getItem(guide.dataset.cle) === '1';
  } catch {
    return false;
  }
}

function retenirVu() {
  try {
    localStorage.setItem(guide.dataset.cle, '1');
  } catch {
    // Pas grave : le guide reviendra à la prochaine visite
  }
}

// Rectangle qui englobe tous les éléments de la zone
function rectangleZone(elements) {
  const rects = elements.map((el) => el.getBoundingClientRect());
  const haut = Math.min(...rects.map((r) => r.top));
  const gauche = Math.min(...rects.map((r) => r.left));
  const bas = Math.max(...rects.map((r) => r.bottom));
  const droite = Math.max(...rects.map((r) => r.right));
  return { top: haut, left: gauche, width: droite - gauche, height: bas - haut };
}

// Place le trou sur la zone, et la carte à côté (à droite, à gauche, dessous ou dessus)
function placer() {
  const trou = guide.querySelector('.tuto-guide__trou');
  const carte = guide.querySelector('.tuto-guide__carte');
  const elements = ETAPES[etape].zone();
  const largeurEcran = window.innerWidth;
  const hauteurEcran = window.innerHeight;
  const l = carte.offsetWidth;
  const h = carte.offsetHeight;

  // Pas de zone : trou vide au centre, carte au centre
  if (!elements) {
    Object.assign(trou.style, { top: `${hauteurEcran / 2}px`, left: `${largeurEcran / 2}px`, width: '0px', height: '0px' });
    Object.assign(carte.style, { top: `${(hauteurEcran - h) / 2}px`, left: `${(largeurEcran - l) / 2}px` });
    return;
  }

  const z = rectangleZone(elements);
  Object.assign(trou.style, {
    top: `${z.top - MARGE}px`,
    left: `${z.left - MARGE}px`,
    width: `${z.width + 2 * MARGE}px`,
    height: `${z.height + 2 * MARGE}px`,
  });

  let x;
  let y;
  if (z.left + z.width + ECART + l <= largeurEcran) {          // à droite
    x = z.left + z.width + ECART;
    y = z.top;
  } else if (z.left - ECART - l >= 0) {                         // à gauche
    x = z.left - ECART - l;
    y = z.top;
  } else if (z.top + z.height + ECART + h <= hauteurEcran) {    // dessous
    x = z.left;
    y = z.top + z.height + ECART;
  } else {                                                      // dessus
    x = z.left;
    y = z.top - ECART - h;
  }

  // La carte reste toujours entièrement dans l'écran
  x = Math.min(Math.max(x, 12), largeurEcran - l - 12);
  y = Math.min(Math.max(y, 12), hauteurEcran - h - 12);
  Object.assign(carte.style, { top: `${y}px`, left: `${x}px` });
}

// Une ligne de la marche à suivre : le texte entre `…` devient du <code>
function creerPointListe(texte) {
  const point = document.createElement('li');
  texte.split('`').forEach((morceau, i) => {
    if (i % 2 === 1) {
      const code = document.createElement('code');
      code.textContent = morceau;
      point.append(code);
    } else {
      point.append(morceau);
    }
  });
  return point;
}

// Affiche l'étape n : textes, points, boutons, puis position
function afficherEtape(n) {
  etape = n;
  const { titre, texte, liste, zone } = ETAPES[n];

  guide.querySelector('#tutoEtape').textContent = `Étape ${n + 1} sur ${ETAPES.length}`;
  guide.querySelector('#tutoTitre').textContent = titre;
  guide.querySelector('#tutoTexte').textContent = texte;

  // Marche à suivre (seulement pour les étapes qui en ont une)
  const listeEtape = guide.querySelector('#tutoListe');
  listeEtape.replaceChildren(...(liste ?? []).map(creerPointListe));
  listeEtape.hidden = !liste;

  guide.querySelectorAll('.tuto-guide__point').forEach((point, i) => {
    point.classList.toggle('tuto-guide__point--fait', i < n);
    point.classList.toggle('tuto-guide__point--actuel', i === n);
  });

  guide.querySelector('[data-tuto="precedent"]').hidden = n === 0;
  guide.querySelector('[data-tuto="suivant"]').textContent = n === ETAPES.length - 1 ? 'Terminer' : 'Suivant';

  // On fait défiler la page pour que la zone soit visible, puis on place le trou
  const elements = zone();
  if (elements) {
    elements[0].scrollIntoView({ block: 'center' });
  }
  placer();

  // Le focus va sur le titre : les lecteurs d'écran lisent la nouvelle étape
  guide.querySelector('#tutoTitre').focus();
}

// Ouvre ou ferme le guide ; le reste de la page devient inactif (inert) pendant le guide
function basculerGuide(ouvrir) {
  guide.hidden = !ouvrir;
  [...document.body.children].forEach((el) => {
    if (el !== guide && el.tagName !== 'SCRIPT') {
      el.inert = ouvrir;
    }
  });

  if (ouvrir) {
    window.addEventListener('resize', placer);
    window.addEventListener('scroll', placer, { passive: true });
    afficherEtape(0);
  } else {
    window.removeEventListener('resize', placer);
    window.removeEventListener('scroll', placer);
    retenirVu();
    window.scrollTo(0, 0);
    // Relancé avec le bouton : on y revient ; sinon on commence par le .nbt
    (declencheur ?? document.getElementById('fichierNbt')).focus();
    declencheur = null;
  }
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

function surClicSuivant() {
  if (etape < ETAPES.length - 1) {
    afficherEtape(etape + 1);
  } else {
    basculerGuide(false);
  }
}

function surClicPrecedent() {
  if (etape > 0) {
    afficherEtape(etape - 1);
  }
}

function surClicPasser() {
  basculerGuide(false);
}

// « Comment publier mon tutoriel ? » : on recommence le guide à l'étape 1
function surClicRelancer() {
  declencheur = boutonRelancer;
  basculerGuide(true);
}

// Échap ferme le guide ; Tab reste dans la carte
function surTouche(e) {
  if (e.key === 'Escape') {
    basculerGuide(false);
    return;
  }
  if (e.key !== 'Tab') return;

  const boutons = [...guide.querySelectorAll('button:not([hidden])')];
  const premier = boutons[0];
  const dernier = boutons[boutons.length - 1];
  if (e.shiftKey && (document.activeElement === premier || document.activeElement.id === 'tutoTitre')) {
    e.preventDefault();
    dernier.focus();
  } else if (!e.shiftKey && document.activeElement === dernier) {
    e.preventDefault();
    premier.focus();
  }
}

/* =========================================================
   Mise en place
   ========================================================= */
function setupListeners() {
  guide.querySelector('[data-tuto="suivant"]').addEventListener('click', surClicSuivant);
  guide.querySelector('[data-tuto="precedent"]').addEventListener('click', surClicPrecedent);
  guide.querySelector('[data-tuto="passer"]').addEventListener('click', surClicPasser);
  guide.addEventListener('keydown', surTouche);
  boutonRelancer?.addEventListener('click', surClicRelancer);
}

if (guide) {
  setupListeners();
  // Ouverture automatique : première publication seulement (pas en modification), une fois par compte
  if (guide.dataset.auto === '1' && !dejaVu()) {
    basculerGuide(true);
  }
}
