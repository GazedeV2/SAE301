/**
 * Fait avancer le joueur de la vue « Minecraft » pendant `duree` secondes,
 * en mode marche (gravité, saut) ou vol, avec collisions sur les blocs.
 *
 * joueur  : { x, y, z (position des pieds), lacet, tangage, vitesseY, auSol, vole }
 * touches : Set des codes de touches enfoncées (e.code : 'KeyW', 'Space'…)
 * estSolide(x, y, z) : voir creerGrilleCollision.js
 *
 * Les valeurs sont proches de celles de Minecraft (en blocs et en secondes).
 */
const LARGEUR          = 0.6;   // largeur du joueur
const HAUTEUR          = 1.8;   // hauteur du joueur
const GRAVITE          = 32;    // blocs/s²
const VITESSE_SAUT     = 8.9;   // ≈ 1,25 bloc de haut
const CHUTE_MAX        = 78;    // vitesse de chute maximale
const VITESSE_MARCHE   = 4.3;
const VITESSE_COURSE   = 5.6;
const VITESSE_VOL      = 10.9;
const VITESSE_VOL_RAPIDE = 21.6;
const VITESSE_VERTICALE  = 7.5; // montée / descente en vol
const PAS_SIMULATION   = 0.01;  // petits pas pour ne jamais traverser un bloc

// Le joueur (une boîte) touche-t-il un bloc solide à cette position ?
function chevaucheBloc(estSolide, x, y, z) {
  const demi = LARGEUR / 2;
  const marge = 1e-6;
  for (let bx = Math.floor(x - demi); bx <= Math.floor(x + demi - marge); bx++) {
    for (let by = Math.floor(y); by <= Math.floor(y + HAUTEUR - marge); by++) {
      for (let bz = Math.floor(z - demi); bz <= Math.floor(z + demi - marge); bz++) {
        if (estSolide(bx, by, bz)) return true;
      }
    }
  }
  return false;
}

// Déplacement horizontal sur un axe, avec montée automatique d'un bloc en marchant
function deplacerHorizontalement(joueur, axe, distance, estSolide) {
  const essai = { x: joueur.x, z: joueur.z, [axe]: joueur[axe] + distance };

  if (!chevaucheBloc(estSolide, essai.x, joueur.y, essai.z)) {
    joueur[axe] = essai[axe];
    return;
  }
  // « Saut automatique » : marche d'un bloc, s'il y a la place au-dessus
  const peutMonter = joueur.auSol && !joueur.vole
    && !chevaucheBloc(estSolide, joueur.x, joueur.y + 1, joueur.z)
    && !chevaucheBloc(estSolide, essai.x, joueur.y + 1, essai.z);
  if (peutMonter) {
    joueur[axe] = essai[axe];
    joueur.y += 1;
  }
}

function deplacerVerticalement(joueur, distance, estSolide) {
  const nouveauY = joueur.y + distance;

  if (!chevaucheBloc(estSolide, joueur.x, nouveauY, joueur.z)) {
    joueur.y = nouveauY;
    joueur.auSol = false;
    return;
  }
  if (distance < 0) {
    // Atterrissage : les pieds se posent sur le dessus du bloc
    const dessus = Math.floor(nouveauY) + 1;
    if (!chevaucheBloc(estSolide, joueur.x, dessus, joueur.z)) joueur.y = dessus;
    joueur.auSol = true;
    joueur.vole = false; // comme en créatif : toucher le sol arrête le vol
  }
  joueur.vitesseY = 0;
}

// Aucun bloc n'est solide : sert au mode « no clip »
const AUCUN_BLOC = () => false;

/**
 * noClip : le joueur vole et traverse tous les blocs (et le sol invisible),
 * comme le mode spectateur de Minecraft.
 */
export function deplacerJoueur(joueur, touches, duree, estSolide, noClip = false) {
  if (noClip) {
    joueur.vole = true;
    estSolide = AUCUN_BLOC;
  }

  // Direction voulue, relative au regard (on ne tient compte que du lacet)
  let avant = 0;
  let cote = 0;
  if (touches.has('KeyW')) avant += 1;
  if (touches.has('KeyS')) avant -= 1;
  if (touches.has('KeyD')) cote += 1;
  if (touches.has('KeyA')) cote -= 1;

  const rapide = touches.has('ControlLeft') || touches.has('ControlRight');
  const vitesse = joueur.vole
    ? (rapide ? VITESSE_VOL_RAPIDE : VITESSE_VOL)
    : (rapide ? VITESSE_COURSE : VITESSE_MARCHE);

  const longueur = Math.hypot(avant, cote) || 1;
  const sin = Math.sin(joueur.lacet);
  const cos = Math.cos(joueur.lacet);
  const vx = ((avant * sin + cote * cos) / longueur) * vitesse;
  const vz = ((-avant * cos + cote * sin) / longueur) * vitesse;

  // Vertical : saut / gravité en marche, montée / descente en vol
  if (joueur.vole) {
    joueur.vitesseY = 0;
    if (touches.has('Space')) joueur.vitesseY += VITESSE_VERTICALE;
    if (touches.has('ShiftLeft') || touches.has('ShiftRight')) joueur.vitesseY -= VITESSE_VERTICALE;
  } else if (touches.has('Space') && joueur.auSol) {
    joueur.vitesseY = VITESSE_SAUT;
    joueur.auSol = false;
  }

  // Simulation en petits pas
  let restant = duree;
  while (restant > 0) {
    const pas = Math.min(PAS_SIMULATION, restant);
    restant -= pas;

    if (!joueur.vole) {
      joueur.vitesseY = Math.max(-CHUTE_MAX, joueur.vitesseY - GRAVITE * pas);
    }
    deplacerHorizontalement(joueur, 'x', vx * pas, estSolide);
    deplacerHorizontalement(joueur, 'z', vz * pas, estSolide);
    deplacerVerticalement(joueur, joueur.vitesseY * pas, estSolide);
  }
}

/**
 * Remonte le joueur jusqu'à une position libre (utile au départ
 * ou quand on change de couche en mode tutoriel).
 */
export function degagerJoueur(joueur, estSolide) {
  while (chevaucheBloc(estSolide, joueur.x, joueur.y, joueur.z)) {
    joueur.y = Math.floor(joueur.y) + 1;
  }
}
