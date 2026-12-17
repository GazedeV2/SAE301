/* =========================================================
   Objets Minecraft emportés par la cascade d'eau (accueil)
   Même physique que les objets lâchés dans l'eau du jeu (calculée par « tick », 20 par seconde) :
   pas de gravité dans l'eau, le courant pousse vers le bas, une petite poussée d'Archimède
   et un frottement à chaque tick. Les objets tournent sur eux-mêmes et flottent de haut en bas.
   Une couche d'eau passe devant eux : ils ont l'air d'être dans l'eau.
   Rien ne tombe si les animations sont réduites ou en mode économie de données.
   ========================================================= */

const cascade = document.querySelector('.accueil-cascade');

// Textures des objets : mêmes fichiers du jeu que la vue 3D (dépôt misode/mcmeta), non hébergées par le site
const TEXTURES = 'https://raw.githubusercontent.com/misode/mcmeta/26.4-assets/assets/minecraft/textures/item/';
const OBJETS = [
  'diamond', 'emerald', 'gold_ingot', 'iron_ingot', 'apple', 'golden_apple',
  'cookie', 'ender_pearl', 'cod', 'salmon', 'tropical_fish',
];

const BLOC = 64;              // 1 bloc = 64 px (la texture d'eau 16 px est agrandie × 4)
const TAILLE_OBJET = 48;      // 16 px agrandis × 3 : bien visibles dans la cascade (2 blocs = 128 px de large)
const TICKS_PAR_SECONDE = 20;

// Physique du jeu (en blocs par tick)
const POUSSEE_COURANT = 0.014;   // l'eau qui tombe entraîne l'objet vers le bas
const POUSSEE_ARCHIMEDE = 0.0005;
const FROTTEMENT = 0.98;          // la vitesse est multipliée par ce nombre à chaque tick
const FROTTEMENT_EAU = 0.99;      // freinage de côté dans l'eau

const NB_MAX = 6;                 // objets à l'écran en même temps (pas plus : éco-conception)
const DELAI_APPARITION = [700, 1800]; // ms entre deux objets (au hasard dans cet intervalle)

const objets = [];
let derniereImage = null;
let animationEnCours = false;

/* =========================================================
   Fonctions utilitaires
   ========================================================= */

// Animations réduites (réglage du site ou du système) : on ne fait rien tomber
function animationsReduites() {
  return document.documentElement.dataset.animations === 'reduites'
    || matchMedia('(prefers-reduced-motion: reduce)').matches;
}

const auHasard = (min, max) => min + Math.random() * (max - min);

// Un nouvel objet apparaît en haut de la partie visible de la cascade
// (source : un objet au hasard, ou l'image donnée)
function creerObjet(source = TEXTURES + OBJETS[Math.floor(Math.random() * OBJETS.length)] + '.png') {
  const image = document.createElement('img');
  image.src = source;
  image.alt = '';
  image.width = TAILLE_OBJET;
  image.height = TAILLE_OBJET;
  image.className = 'accueil-cascade__objet';
  cascade.append(image);

  const haut = cascade.getBoundingClientRect().top + window.scrollY;
  objets.push({
    image,
    x: auHasard(0, cascade.clientWidth - TAILLE_OBJET) / BLOC,
    y: Math.max(0, window.scrollY - haut - TAILLE_OBJET) / BLOC,
    // Comme un objet lâché dans le jeu : petit saut vers le haut, légère poussée de côté
    vx: auHasard(-0.1, 0.1),
    vy: -0.2,
    age: 0,
    decalage: Math.random() * Math.PI * 2, // chaque objet tourne et flotte à son rythme
  });
}

// Un tick de physique (blocs par tick ; y vers le bas)
function avancerTick(objet) {
  objet.vy += POUSSEE_COURANT;
  if (objet.vy > -0.06) objet.vy -= POUSSEE_ARCHIMEDE;

  objet.x += objet.vx;
  objet.y += objet.vy;

  // L'objet reste dans la cascade (il rebondit doucement sur les bords)
  const largeur = (cascade.clientWidth - TAILLE_OBJET) / BLOC;
  if (objet.x < 0 || objet.x > largeur) {
    objet.x = Math.min(Math.max(objet.x, 0), largeur);
    objet.vx = -objet.vx * 0.5;
  }

  objet.vx *= FROTTEMENT * FROTTEMENT_EAU;
  objet.vy *= FROTTEMENT;
  objet.age += 1;
}

/* =========================================================
   Animation
   ========================================================= */
function dessiner(temps) {
  const ticks = derniereImage === null ? 0 : Math.min((temps - derniereImage) / 1000 * TICKS_PAR_SECONDE, 4);
  derniereImage = temps;

  const basVisible = window.scrollY + window.innerHeight - (cascade.getBoundingClientRect().top + window.scrollY);
  const hauteur = cascade.clientHeight;

  for (let i = objets.length - 1; i >= 0; i--) {
    const objet = objets[i];
    // Ticks entiers + fraction : même vitesse quel que soit l'écran (60 ou 144 images/s)
    objet.reste = (objet.reste ?? 0) + ticks;
    while (objet.reste >= 1) {
      avancerTick(objet);
      objet.reste -= 1;
    }

    const pxY = objet.y * BLOC;
    // Sorti de l'écran ou du bas de la cascade : on le retire
    if (pxY > basVisible + TAILLE_OBJET || pxY > hauteur - TAILLE_OBJET) {
      objet.image.remove();
      objets.splice(i, 1);
      continue;
    }

    // Comme dans le jeu : rotation d'environ 1 radian par seconde et léger flottement
    const age = objet.age + objet.reste;
    const rotation = age / 20 + objet.decalage;
    const flottement = (Math.sin(age / 10 + objet.decalage) * 0.1) * BLOC;
    // Rotation autour de l'axe vertical simulée en 2D : l'image s'affine (40 % au moins, pour rester lisible) puis s'élargit
    const largeurApparente = Math.max(Math.abs(Math.cos(rotation)), 0.4);
    objet.image.style.transform =
      `translate(${objet.x * BLOC}px, ${pxY + flottement}px) scaleX(${largeurApparente.toFixed(3)})`;
    // Apparition et disparition en douceur (les objets « sortent » de l'eau puis s'y fondent)
    objet.image.style.opacity = Math.min(1, age / 10, (hauteur - pxY) / 200).toFixed(2);
  }

  if (objets.length > 0) {
    requestAnimationFrame(dessiner);
  } else {
    animationEnCours = false;
    derniereImage = null;
  }
}

function lancerAnimation() {
  if (!animationEnCours) {
    animationEnCours = true;
    requestAnimationFrame(dessiner);
  }
}

// Fait apparaître un objet de temps en temps, tant que la page est visible
function programmerApparition() {
  setTimeout(() => {
    if (!document.hidden && !animationsReduites() && objets.length < NB_MAX) {
      creerObjet();
      lancerAnimation();
    }
    programmerApparition();
  }, auHasard(...DELAI_APPARITION));
}

// Easter egg : le cube miné sur l'accueil (js/accueil.js) tombe dans la cascade
window.lacherDansCascade = function (source) {
  if (!cascade || animationsReduites()) return;
  creerObjet(source);
  lancerAnimation();
};

/* =========================================================
   Mise en place
   ========================================================= */
if (cascade && cascade.dataset.objets === 'oui') {
  programmerApparition();
}
