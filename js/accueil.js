/* =========================================================
   Réglages
   ========================================================= */
// Phrases affichées au hasard sous le logo, comme sur l'écran titre de Minecraft
const PHRASES = [
  'Visite en 3D !',
  'Couche par couche !',
  'Sans lancer le jeu !',
  'Fait avec des cubes !',
  '100 % bloc !',
  'Aussi en mode créatif !',
  'Attention aux creepers !',
  'Pioche non fournie !',
  'GTA 6 goty',
  'C418 le goat !',
  'SAE 301',
  'R.I.P technoblade',
  'SAIKO SAIKO',
  'FEIK!!',
  'ryōiki tenkai',
  'Bye 2026 !',
];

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

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  const phrase = document.getElementById('phraseAccueil');
  phrase.textContent = choisirPhrase(phrase.textContent);
  phrase.addEventListener('click', surClicPhrase);
}

window.addEventListener('load', setupListeners);
