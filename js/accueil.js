/* =========================================================
   Réglages
   ========================================================= */
// Phrases affichées au hasard sous le logo, comme sur l'écran titre de Minecraft
const PHRASES = [
  'Visite en 3D !',
  'Couche par couche !',
  'GTA 6 goty',
  'C418 le goat !',
  'SAE 301',
  'R.I.P technoblade',
  'SAIKO SAIKO',
  'FEIK!!',
  'ryōiki tenkai',
  'Bye 2026 !',
  'Im old !',
  'Merry Krissmoss !',
  'Mark !',
  'Blocs.',
  'Tutoriels intéractifs !',
  'Partage tes créations !',
  'Poulet :D',
  'All hail Notch !',
];
const PHRASE_ANNIVERSAIRE = 'Joyeux anniversaire Minecraft !'; // le 17 mai (sortie du jeu en 2009)

// Easter egg : miner le cube en cliquant dessus, comme un bloc dans le jeu
const CLICS_POUR_MINER = 10;
const TEXTURE_FISSURES = 'https://raw.githubusercontent.com/misode/mcmeta/26.4-assets/assets/minecraft/textures/block/destroy_stage_';
const DELAI_OUBLI_MINAGE = 3000;  // ms sans clic : les fissures disparaissent (comme si on lâchait le clic)
const DELAI_REAPPARITION = 4000;  // ms avant que le cube revienne

let clicsMinage = 0;
let minuteurOubli = null;
let fissures = null;

/* =========================================================
   Fonctions utilitaires
   ========================================================= */
function choisirPhrase(phraseActuelle) {
  // On évite de retomber sur la même phrase
  const autres = PHRASES.filter((phrase) => phrase !== phraseActuelle);
  return autres[Math.floor(Math.random() * autres.length)];
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Un clic sur la phrase en affiche une autre ---
function surClicPhrase(e) {
  const phrase = e.currentTarget;
  phrase.textContent = choisirPhrase(phrase.textContent);
}

// --- Minage du cube ---
// Au premier clic : le cube est placé dans une zone qui reçoit les fissures (textures du jeu)
function preparerMinage(cube) {
  const zone = document.createElement('span');
  zone.className = 'accueil-cube-zone';
  cube.before(zone);
  zone.append(cube);

  fissures = document.createElement('span');
  fissures.className = 'accueil-cube-zone__fissures';
  fissures.setAttribute('aria-hidden', 'true');
  // Les fissures prennent la forme du cube (les parties transparentes de l'image restent vides)
  fissures.style.maskImage = `url("${cube.src}")`;
  fissures.style.webkitMaskImage = `url("${cube.src}")`;
  zone.append(fissures);

  // On charge les 10 étapes de fissures d'un coup (environ 200 octets chacune) pour éviter un clignement
  for (let i = 0; i < 10; i++) new Image().src = TEXTURE_FISSURES + i + '.png';
}

function oublierMinage() {
  clicsMinage = 0;
  fissures.hidden = true;
}

function casserCube(cube) {
  clearTimeout(minuteurOubli);
  oublierMinage();
  cube.classList.add('accueil-cube--casse');
  window.lacherDansCascade?.(cube.src); // le cube « tombe » dans la cascade d'eau

  setTimeout(() => cube.classList.remove('accueil-cube--casse'), DELAI_REAPPARITION);
}

function surClicCube(e) {
  const cube = e.currentTarget;
  if (cube.classList.contains('accueil-cube--casse')) return;
  if (!fissures) preparerMinage(cube);

  clicsMinage++;
  if (clicsMinage >= CLICS_POUR_MINER) {
    casserCube(cube);
    return;
  }

  // Étapes 0 à 9 réparties sur les clics
  const etape = Math.round((clicsMinage - 1) * 9 / (CLICS_POUR_MINER - 2));
  fissures.style.backgroundImage = `url("${TEXTURE_FISSURES}${etape}.png")`;
  fissures.hidden = false;

  clearTimeout(minuteurOubli);
  minuteurOubli = setTimeout(oublierMinage, DELAI_OUBLI_MINAGE);
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  const phrase = document.getElementById('phraseAccueil');
  const aujourdHui = new Date();
  const anniversaire = aujourdHui.getMonth() === 4 && aujourdHui.getDate() === 17; // mois comptés à partir de 0
  phrase.textContent = anniversaire ? PHRASE_ANNIVERSAIRE : choisirPhrase(phrase.textContent);
  phrase.addEventListener('click', surClicPhrase);

  document.querySelector('.accueil-cube').addEventListener('click', surClicCube);
}

window.addEventListener('load', setupListeners);
