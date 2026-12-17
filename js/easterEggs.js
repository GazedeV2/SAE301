/* =========================================================
   Easter eggs communs à toutes les pages (chargé par afficherEnTete)
   - Progrès façon Minecraft : bulle « Progrès réalisé ! » la première fois que l'on
     ouvre la vue Minecraft, que l'on aime un tutoriel ou que l'on publie
   - Herobrine (page compte) : un clic dessus et il est « retiré »
   - Engrenage des paramètres (page compte) survolé ou sélectionné 3 secondes :
     un creeper arrive et fait exploser la photo de profil
   - Cloche des notifications cliquée 10 fois très vite : un villageois répond « Hmm ? »
   - Mode nuit : après 10 secondes, un phantom traverse l'écran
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

const DELAI_PHANTOM = 10 * 1000;  // 10 secondes en mode nuit

const DELAI_CREEPER = 3000;       // ms sur l'engrenage avant que le creeper arrive
const DUREE_GONFLEMENT = 1500;    // ms où il gonfle avant d'exploser
const DELAI_RETOUR_PHOTO = 4000;  // ms avant que la photo de profil revienne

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

  // Centrée sous l'élément, mais sans dépasser des bords de la fenêtre
  const zone = cible.getBoundingClientRect();
  const demiLargeur = bulle.offsetWidth / 2 + 8;
  const centre = Math.min(Math.max(zone.left + zone.width / 2, demiLargeur), window.innerWidth - demiLargeur);
  bulle.style.left = (centre + window.scrollX) + 'px';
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
  afficherBulle(e.currentTarget, 'Herobrine a été retiré', 'easter-bulle--sombre');
  e.currentTarget.closest('.compte-herobrine').hidden = true; // il revient au prochain chargement de la page
}

/* =========================================================
   Cloche des notifications cliquée très vite : un villageois s'étonne
   ========================================================= */
let clicsCloche = [];

function surClicClocheEasterEgg(e) {
  const maintenant = Date.now();
  clicsCloche = clicsCloche.filter((temps) => maintenant - temps < DELAI_CLICS_CLOCHE);
  clicsCloche.push(maintenant);
  if (clicsCloche.length >= CLICS_CLOCHE) {
    clicsCloche = [];
    afficherBulle(e.currentTarget, 'Hmm ?', 'easter-bulle--villageois');
  }
}

/* =========================================================
   Dessin en pixels : chaque lettre du dessin est une couleur, « . » est vide
   ========================================================= */
function creerDessinPixels(dessin, couleurs, taillePixel) {
  const ns = 'http://www.w3.org/2000/svg';
  const largeur = dessin[0].length;
  const hauteur = dessin.length;
  const svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', `0 0 ${largeur} ${hauteur}`);
  svg.setAttribute('width', largeur * taillePixel);
  svg.setAttribute('height', hauteur * taillePixel);
  svg.setAttribute('shape-rendering', 'crispEdges');
  dessin.forEach((ligne, y) => {
    [...ligne].forEach((pixel, x) => {
      if (pixel === '.') return;
      const carre = document.createElementNS(ns, 'rect');
      carre.setAttribute('x', x);
      carre.setAttribute('y', y);
      carre.setAttribute('width', 1);
      carre.setAttribute('height', 1);
      carre.setAttribute('fill', couleurs[pixel]);
      svg.append(carre);
    });
  });
  return svg;
}

/* =========================================================
   Creeper (page compte) : 3 secondes sur l'engrenage des paramètres,
   à la souris ou au clavier, et il fait exploser la photo de profil
   ========================================================= */
// Creeper vu de face (8 × 14) : V / v = deux verts, N = visage
const DESSIN_CREEPER = [
  'VVvVVvVV',
  'VvVVVVvV',
  'VNNVVNNV',
  'vNNVvNNV',
  'VVvNNVVv',
  'VvNNNNVV',
  'VVNVVNVv',
  'vVVVvVVV',
  '..VvVV..',
  '..VVvV..',
  '..vVVV..',
  '..VVVv..',
  '.VvVVvV.',
  '.VV..VV.',
];
const COULEURS_CREEPER = { V: '#5BB33A', v: '#3F8A26', N: '#1B1B1F' };

let minuteurCreeper = null;
let creeperEnCours = false;

function faireExploser(avatar, creeper) {
  creeper.remove();

  // Fumée : des carrés gris partent du centre de la photo
  const zone = avatar.getBoundingClientRect();
  const centreX = zone.left + zone.width / 2 + window.scrollX;
  const centreY = zone.top + zone.height / 2 + window.scrollY;
  for (let i = 0; i < 12; i++) {
    const angle = (i / 12) * Math.PI * 2;
    const distance = 50 + Math.random() * 40;
    const fumee = document.createElement('span');
    fumee.className = 'easter-fumee';
    fumee.setAttribute('aria-hidden', 'true');
    fumee.style.left = centreX + 'px';
    fumee.style.top = centreY + 'px';
    fumee.style.setProperty('--dx', Math.cos(angle) * distance + 'px');
    fumee.style.setProperty('--dy', Math.sin(angle) * distance + 'px');
    document.body.append(fumee);
    setTimeout(() => fumee.remove(), 700);
  }

  avatar.classList.add('profil__avatar--explose');
  afficherBulle(avatar, 'Boum ! Ta photo a explosé', 'easter-bulle--sombre');

  setTimeout(() => {
    avatar.classList.remove('profil__avatar--explose');
    creeperEnCours = false;
  }, DELAI_RETOUR_PHOTO);
}

function lancerCreeper() {
  const avatar = document.querySelector('.compte .profil__avatar');
  if (!avatar || creeperEnCours) return;
  creeperEnCours = true;

  // Le creeper se place juste à gauche de la photo, les pieds au même niveau
  const creeper = document.createElement('div');
  creeper.className = 'easter-creeper';
  creeper.setAttribute('aria-hidden', 'true');
  creeper.append(creerDessinPixels(DESSIN_CREEPER, COULEURS_CREEPER, 5));
  const zone = avatar.getBoundingClientRect();
  creeper.style.left = (Math.max(zone.left - 44, 4) + window.scrollX) + 'px'; // sans sortir de l'écran
  creeper.style.top = (zone.bottom + window.scrollY - 70) + 'px';
  document.body.append(creeper);

  // Il arrive, puis gonfle en clignotant, puis explose (minuteurs : ça marche aussi sans animations)
  setTimeout(() => creeper.classList.add('easter-creeper--gonfle'), 800);
  setTimeout(() => faireExploser(avatar, creeper), 800 + DUREE_GONFLEMENT);
}

function surDebutEngrenage() {
  clearTimeout(minuteurCreeper);
  minuteurCreeper = setTimeout(lancerCreeper, DELAI_CREEPER);
}

function surFinEngrenage() {
  clearTimeout(minuteurCreeper); // on est parti trop tôt : pas de creeper
}

/* =========================================================
   Phantom : il apparaît quand on « ne dort pas » (mode nuit depuis 10 secondes)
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
  const svg = creerDessinPixels(DESSIN_PHANTOM, COULEURS_PHANTOM, 6);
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
  document.getElementById('btnNotifications')?.addEventListener('click', surClicClocheEasterEgg);

  // Engrenage de la page compte : souris dessus ou sélection au clavier (Tab)
  const engrenage = document.querySelector('.compte .profil__parametres');
  if (engrenage) {
    engrenage.addEventListener('mouseenter', surDebutEngrenage);
    engrenage.addEventListener('focus', surDebutEngrenage);
    engrenage.addEventListener('mouseleave', surFinEngrenage);
    engrenage.addEventListener('blur', surFinEngrenage);
  }

  surveillerModeNuit();
}

setupEasterEggs();
