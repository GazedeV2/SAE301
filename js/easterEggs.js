/* =========================================================
   Easter eggs communs à toutes les pages (chargé par afficherEnTete)
   - Progrès façon Minecraft : bulle « Progrès réalisé ! » la première fois que l'on
     ouvre la vue Minecraft, que l'on aime un tutoriel ou que l'on publie
   - Herobrine (page compte) : un clic dessus et il est « retiré »
   - Cloche des notifications cliquée 10 fois très vite : un villageois répond « Hmm ? »
   - Mode nuit : après 3 minutes sans dormir, un phantom traverse l'écran
   Tout est décoratif (aria-hidden) et ne bloque jamais l'utilisation du site.
   ========================================================= */

const scriptEasterEggs = document.currentScript;

/* =========================================================
   Réglages
   ========================================================= */
const TEXTURES_OBJETS = 'https://raw.githubusercontent.com/misode/mcmeta/26.4-assets/assets/minecraft/textures/item/';

// Progrès possibles : titre et icône (texture d'objet du jeu)
const PROGRES = {
  vueMinecraft: { titre: 'Bienvenue dans le jeu', icone: 'spyglass' },     // vue Minecraft
  aime:         { titre: 'Un ami pour la vie', icone: 'cookie' },          // premier j'aime
  publie:       { titre: 'Bâtisseur en herbe', icone: 'writable_book' },   // premier tutoriel publié
};
const DUREE_BULLE = 5000;        // ms d'affichage d'une bulle de progrès

const CLICS_CLOCHE = 10;          // clics rapides sur la cloche
const DELAI_CLICS_CLOCHE = 3000;  // ms pour faire ces clics

const DELAI_PHANTOM = 3 * 60 * 1000; // 3 minutes en mode nuit

/* =========================================================
   Fonctions utilitaires
   ========================================================= */
function animationsReduites() {
  return document.documentElement.dataset.animations === 'reduites'
    || matchMedia('(prefers-reduced-motion: reduce)').matches;
}

// Petite bulle de texte posée à côté d'un élément (disparaît toute seule)
function afficherBulle(cible, texte, classe) {
  const bulle = document.createElement('span');
  bulle.className = 'easter-bulle ' + classe;
  bulle.setAttribute('aria-hidden', 'true');
  bulle.textContent = texte;
  document.body.append(bulle);

  const zone = cible.getBoundingClientRect();
  bulle.style.left = (zone.left + zone.width / 2 + window.scrollX) + 'px';
  bulle.style.top = (zone.bottom + window.scrollY) + 'px'; // sous l'élément (la cloche est tout en haut de la page)
  setTimeout(() => bulle.remove(), 2500);
}

/* =========================================================
   Progrès façon Minecraft (retenus dans le navigateur, par compte)
   ========================================================= */
const cleProgres = 'cubarium-progres-' + (scriptEasterEggs?.dataset.utilisateur || 'visiteur');

function progresDejaRealises() {
  try {
    return JSON.parse(localStorage.getItem(cleProgres)) || [];
  } catch {
    return []; // stockage indisponible ou abîmé : on repart de zéro
  }
}

function realiserProgres(nom) {
  const faits = progresDejaRealises();
  if (faits.includes(nom) || !PROGRES[nom]) return;
  try {
    localStorage.setItem(cleProgres, JSON.stringify([...faits, nom]));
  } catch {
    return; // sans stockage, on n'affiche rien (sinon la bulle reviendrait à chaque fois)
  }

  const progres = PROGRES[nom];
  const bulle = document.createElement('div');
  bulle.className = 'easter-progres';
  bulle.setAttribute('aria-hidden', 'true');

  const icone = document.createElement('img');
  icone.src = TEXTURES_OBJETS + progres.icone + '.png';
  icone.alt = '';
  icone.width = 32;
  icone.height = 32;
  icone.className = 'easter-progres__icone';

  const titre = document.createElement('span');
  titre.className = 'easter-progres__titre';
  titre.textContent = 'Progrès réalisé !';

  const texte = document.createElement('span');
  texte.className = 'easter-progres__texte';
  texte.textContent = progres.titre;

  bulle.append(icone, titre, texte);
  document.body.append(bulle);
  setTimeout(() => bulle.remove(), DUREE_BULLE);
}

function surveillerProgres() {
  // Tutoriel tout juste publié (publier.php renvoie vers tuto3D.php?…&publie=1)
  if (new URLSearchParams(location.search).has('publie')) realiserProgres('publie');

  // Tutoriel aimé (le bouton « J'aime » est actif au retour du formulaire)
  if (document.querySelector('.tuto3d-action--aime.tuto3d-action--actif')) realiserProgres('aime');

  // Entrée dans la vue Minecraft
  document.getElementById('btnVueMinecraft')?.addEventListener('click', () => realiserProgres('vueMinecraft'));
}

/* =========================================================
   Herobrine (page compte) : « Removed Herobrine », comme dans les notes de version du jeu
   ========================================================= */
function surClicHerobrine(e) {
  afficherBulle(e.currentTarget, 'Herobrine a été retiré', 'easter-bulle--herobrine');
  e.currentTarget.closest('.compte-herobrine').hidden = true; // il revient au prochain chargement de la page
}

/* =========================================================
   Cloche des notifications cliquée très vite : un villageois s'étonne
   ========================================================= */
let clicsCloche = [];

function surClicCloche(e) {
  const maintenant = Date.now();
  clicsCloche = clicsCloche.filter((temps) => maintenant - temps < DELAI_CLICS_CLOCHE);
  clicsCloche.push(maintenant);
  if (clicsCloche.length >= CLICS_CLOCHE) {
    clicsCloche = [];
    afficherBulle(e.currentTarget, 'Hmm ?', 'easter-bulle--villageois');
  }
}

/* =========================================================
   Phantom : il apparaît quand on « ne dort pas » (mode nuit depuis 3 minutes)
   ========================================================= */
// Dessin en pixels (16 × 7) : W = ailes, B = corps, G = yeux
const DESSIN_PHANTOM = [
  'W..............W',
  'WW............WW',
  '.WWW...BB...WWW.',
  '..WWWWBBBBWWWW..',
  '....WWBGGBWW....',
  '.......BB.......',
  '......B..B......',
];
const COULEURS_PHANTOM = { W: '#4C5C8A', B: '#2E3A63', G: '#7CFC5A' };

function creerPhantom() {
  const ns = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', '0 0 16 7');
  svg.setAttribute('width', '96');
  svg.setAttribute('height', '42');
  svg.setAttribute('shape-rendering', 'crispEdges');
  DESSIN_PHANTOM.forEach((ligne, y) => {
    [...ligne].forEach((pixel, x) => {
      if (pixel === '.') return;
      const carre = document.createElementNS(ns, 'rect');
      carre.setAttribute('x', x);
      carre.setAttribute('y', y);
      carre.setAttribute('width', 1);
      carre.setAttribute('height', 1);
      carre.setAttribute('fill', COULEURS_PHANTOM[pixel]);
      svg.append(carre);
    });
  });

  const phantom = document.createElement('div');
  phantom.className = 'easter-phantom';
  phantom.setAttribute('aria-hidden', 'true');
  phantom.append(svg);
  phantom.addEventListener('animationend', () => phantom.remove());
  document.body.append(phantom);
}

// Le mode nuit est choisi dans les préférences : il ne change pas pendant que la page est ouverte
function surveillerModeNuit() {
  if (document.documentElement.dataset.mode !== 'nuit') return;
  setTimeout(() => {
    if (!document.hidden && !animationsReduites()) creerPhantom();
  }, DELAI_PHANTOM);
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupEasterEggs() {
  surveillerProgres();

  document.querySelector('.compte-herobrine__tete')?.addEventListener('click', surClicHerobrine);
  document.getElementById('btnNotifications')?.addEventListener('click', surClicCloche);

  surveillerModeNuit();
}

setupEasterEggs();
