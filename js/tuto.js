import { NbtFile, Structure, StructureRenderer } from './bibliotheques3d.js';
import { chargerRessources } from './chargerRessources.js?v=2'; // ?v= : changer le numéro à chaque modification du fichier (cache)
import { creerMatriceVue } from './creerMatriceVue.js';
import { structureJusquA } from './structureJusquA.js';
import { compterBlocsCouche } from './compterBlocsCouche.js';
import { formaterStacks } from './formaterStacks.js?v=2'; // ?v= : changer le numéro à chaque modification du fichier (cache)
import { creerMatriceVuePremierePersonne } from './creerMatriceVuePremierePersonne.js';
import { creerGrilleCollision } from './creerGrilleCollision.js';
import { deplacerJoueur, degagerJoueur } from './deplacerJoueur.js';
import { normaliserStructureDeepslate } from './normaliserStructure.js';
import { limiterEloignement } from './limiterEloignement.js';

/* =========================================================
   Réglages
   ========================================================= */
const VITESSE_SOURIS   = 0.01;               // radians par pixel glissé
const PAS_CLAVIER      = 0.1;                // radians par appui sur une flèche
const FACTEUR_ZOOM     = 1.2;                // zoom des boutons, du clavier et du double-clic
const INCLINAISON_MAX  = Math.PI / 2 - 0.05; // évite de passer sous la structure
const SENSIBILITE_SOURIS = 0.0025;           // vue Minecraft : radians par pixel
const DELAI_DOUBLE_ESPACE = 300;             // ms entre deux appuis pour basculer le vol
const MARGE_ELOIGNEMENT = 16;                // vue Minecraft : blocs autorisés autour de la structure
const DUREE_MESSAGE_LIMITE = 2000;           // ms d'affichage du message « Limite atteinte »
const TOUCHES_JEU = new Set([
  'KeyW', 'KeyA', 'KeyS', 'KeyD', 'Space', 'ShiftLeft', 'ShiftRight',
  'ControlLeft', 'ControlRight', 'KeyF', 'KeyN', 'F3',
]);

/* =========================================================
   Données partagées entre les gestionnaires
   ========================================================= */
let gl = null;
let rendu = null;               // StructureRenderer de Deepslate
let structureComplete = null;
let taille = [1, 1, 1];         // [x, y, z] de la structure
let camera = { inclinaison: 0.6, rotation: 0.8, distance: 10 };
let distanceMin = 1;
let distanceMax = 100;

let coucheActuelle = null;      // null = hors du mode tutoriel
let compteursAffiches = null;   // null = matériaux de toute la structure
let materiauxDeplies = false;
let glissement = null;          // dernière position du pointeur pendant un glisser
let dessinPrevu = false;

// Vue « Minecraft » (première personne)
let estSolide = () => false;    // collisions de la structure affichée
let modeMinecraft = false;
let noClip = false;             // traverser les blocs
let joueur = null;
const touches = new Set();      // touches enfoncées (e.code)
let idBoucle = null;
let dernierTemps = 0;
let dernierEspace = 0;
let minuteurLimite = null;      // cache le message « Limite atteinte »

// Easter egg : écran de débogage F3, comme dans Minecraft
let panneauF3 = null;
let imagesComptees = 0;
let debutComptage = 0;
let imagesParSeconde = 0;

/* =========================================================
   Affichage 3D
   ========================================================= */
function afficherEtat(message) {
  const etat = document.getElementById('etat3d');
  etat.textContent = message;
  etat.hidden = message === '';
}

function ajusterTailleCanvas() {
  if (!rendu) return;
  const canvas = document.getElementById('canvas3d');
  const ratio = window.devicePixelRatio || 1;
  canvas.width = Math.round(canvas.clientWidth * ratio);
  canvas.height = Math.round(canvas.clientHeight * ratio);
  rendu.setViewport(0, 0, canvas.width, canvas.height);
}

function dessiner() {
  dessinPrevu = false;
  gl.clearColor(0, 0, 0, 0); // fond transparent : on voit le fond de la page
  gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
  const vue = modeMinecraft ? creerMatriceVuePremierePersonne(joueur) : creerMatriceVue(camera, taille);
  rendu.drawStructure(vue);
}

// Change la structure dessinée (et ses collisions)
function changerStructure(structure) {
  estSolide = creerGrilleCollision(structure);
  rendu.setStructure(structure);
  if (modeMinecraft && !noClip) degagerJoueur(joueur, estSolide);
}

// On ne redessine qu'une fois par image, et seulement quand quelque chose change
function demanderDessin() {
  if (!rendu || dessinPrevu) return;
  dessinPrevu = true;
  requestAnimationFrame(dessiner);
}

function recentrerCamera() {
  const rayon = Math.hypot(...taille) / 2;
  distanceMin = 1;
  distanceMax = Math.min(rayon * 6 + 10, 450); // la caméra Deepslate voit jusqu'à 500 blocs
  camera = { inclinaison: 0.6, rotation: 0.8, distance: rayon * 1.8 + 2 };
  demanderDessin();
}

function tourner(rotation, inclinaison) {
  camera.rotation += rotation;
  camera.inclinaison = Math.min(INCLINAISON_MAX, Math.max(-INCLINAISON_MAX, camera.inclinaison + inclinaison));
  demanderDessin();
}

function zoomer(facteur) {
  camera.distance = Math.min(distanceMax, Math.max(distanceMin, camera.distance * facteur));
  demanderDessin();
}

/* =========================================================
   Tableau des matériaux
   ========================================================= */
function majMateriaux() {
  let totalBlocs = 0;
  let totalStacks = 0;

  document.querySelectorAll('#listeMateriaux tr').forEach((ligne) => {
    const bloc = ligne.dataset.bloc;
    const tailleStack = Number(ligne.dataset.stack);
    const quantite = compteursAffiches
      ? (compteursAffiches[bloc] ?? 0)
      : Number(ligne.dataset.qteTotale);

    ligne.querySelector('.tuto3d-materiaux__qte').textContent = quantite;
    ligne.querySelector('.tuto3d-materiaux__stacks').textContent = formaterStacks(quantite, tailleStack);

    const repliee = ligne.hasAttribute('data-supplementaire') && !materiauxDeplies;
    ligne.hidden = quantite === 0 || repliee;

    totalBlocs += quantite;
    totalStacks += Math.ceil(quantite / Math.max(1, tailleStack));
  });

  const totalBlocsEl = document.getElementById('totalBlocs');
  if (totalBlocsEl) {
    totalBlocsEl.textContent = totalBlocs.toLocaleString('fr-FR');
    document.getElementById('totalStacks').textContent = totalStacks;
  }
  document.getElementById('titreCouche').textContent =
    coucheActuelle ? ` · couche ${coucheActuelle}` : '';
}

/* =========================================================
   Mode tutoriel (couche par couche)
   ========================================================= */
function afficherCouche(couche) {
  const nbCouches = taille[1];
  coucheActuelle = Math.min(nbCouches, Math.max(1, couche));

  changerStructure(structureJusquA(structureComplete, coucheActuelle));

  const curseur = document.getElementById('curseurCouche');
  curseur.value = coucheActuelle;
  // Part remplie de la barre (utilisée par le CSS pour colorer le curseur)
  curseur.style.setProperty('--progression', nbCouches > 1 ? (coucheActuelle - 1) / (nbCouches - 1) : 1);
  document.getElementById('libelleCouche').textContent = `Couche ${coucheActuelle} sur ${nbCouches}`;
  document.getElementById('btnCouchePrecedente').disabled = coucheActuelle === 1;
  document.getElementById('btnCoucheSuivante').disabled = coucheActuelle === nbCouches;

  compteursAffiches = compterBlocsCouche(structureComplete, coucheActuelle);
  majMateriaux();
  demanderDessin();
}

function quitterTutoriel() {
  coucheActuelle = null;
  compteursAffiches = null;
  changerStructure(structureComplete);

  document.getElementById('barreTuto').hidden = true;
  document.getElementById('btnLancerTuto').hidden = false;
  document.getElementById('btnLancerTuto').focus();

  majMateriaux();
  demanderDessin();
}

/* =========================================================
   Vue « Minecraft » : déplacement à la première personne
   ========================================================= */
function creerJoueur() {
  // Départ devant la structure, les pieds sur le sol invisible, regard vers elle
  const nouveau = {
    x: taille[0] / 2, y: 0, z: taille[2] + 3,
    lacet: 0, tangage: 0.15,
    vitesseY: 0, auSol: true, vole: false,
  };
  degagerJoueur(nouveau, estSolide);
  return nouveau;
}

function afficherModeDeplacement() {
  let mode = 'marche';
  if (noClip) mode = 'no clip';
  else if (joueur?.vole) mode = 'vol';
  document.getElementById('modeDeplacement').textContent = 'Mode : ' + mode;
}

function basculerVol() {
  if (noClip) return; // en no clip, on vole toujours
  joueur.vole = !joueur.vole;
  joueur.vitesseY = 0;
  afficherModeDeplacement();
}

// No clip : traverser les blocs (touche N, seulement en vue Minecraft)
function basculerNoClip() {
  noClip = !noClip;

  if (joueur) {
    joueur.vitesseY = 0;
    // En le désactivant, on ressort du bloc où l'on se trouve, et on reste en vol
    if (!noClip) degagerJoueur(joueur, estSolide);
  }
  afficherModeDeplacement();
}

// Message affiché quelques secondes quand le joueur touche la limite d'éloignement
function afficherMessageLimite() {
  const message = document.getElementById('limiteMinecraft');
  message.hidden = false;
  clearTimeout(minuteurLimite);
  minuteurLimite = setTimeout(() => { message.hidden = true; }, DUREE_MESSAGE_LIMITE);
}

function boucleMinecraft(temps) {
  const duree = Math.min((temps - dernierTemps) / 1000, 0.05); // au plus 50 ms par image
  dernierTemps = temps;

  deplacerJoueur(joueur, touches, duree, estSolide, noClip);
  if (limiterEloignement(joueur, taille, MARGE_ELOIGNEMENT)) afficherMessageLimite();
  dessiner();
  if (panneauF3) mettreAJourF3(temps);

  if (modeMinecraft) idBoucle = requestAnimationFrame(boucleMinecraft);
}

/* =========================================================
   Easter egg : écran F3 (coordonnées, images par seconde, bloc visé)
   ========================================================= */
function basculerF3() {
  if (panneauF3) {
    panneauF3.remove();
    panneauF3 = null;
    return;
  }
  panneauF3 = document.createElement('pre');
  panneauF3.className = 'tuto3d-f3';
  panneauF3.setAttribute('aria-hidden', 'true'); // simple clin d'œil visuel
  document.getElementById('hudMinecraft').append(panneauF3);
  imagesComptees = 0;
  debutComptage = performance.now();
}

// Orientation du regard, avec les mêmes noms que dans Minecraft
function orientation(dx, dz) {
  if (Math.abs(dx) > Math.abs(dz)) return dx > 0 ? 'east (Towards positive X)' : 'west (Towards negative X)';
  return dz > 0 ? 'south (Towards positive Z)' : 'north (Towards negative Z)';
}

// On avance pas à pas dans la direction du regard jusqu'à toucher un bloc (8 blocs au plus)
function chercherBlocVise(dx, dy, dz) {
  const yeux = joueur.y + 1.62;
  for (let d = 0; d < 8; d += 0.05) {
    const pos = [Math.floor(joueur.x + dx * d), Math.floor(yeux + dy * d), Math.floor(joueur.z + dz * d)];
    if (!estSolide(...pos) || pos[1] < 0) continue;
    const bloc = structureComplete.getBlock(pos);
    return { pos, nom: bloc ? bloc.state.getName().toString() : '?' };
  }
  return null;
}

function mettreAJourF3(temps) {
  imagesComptees++;
  if (temps - debutComptage >= 1000) {
    imagesParSeconde = Math.round(imagesComptees * 1000 / (temps - debutComptage));
    imagesComptees = 0;
    debutComptage = temps;
  }

  // Direction du regard, calculée avec le lacet et le tangage
  const dx = Math.cos(joueur.tangage) * Math.sin(joueur.lacet);
  const dy = -Math.sin(joueur.tangage);
  const dz = -Math.cos(joueur.tangage) * Math.cos(joueur.lacet);
  const vise = chercherBlocVise(dx, dy, dz);
  const lacetDegres = ((joueur.lacet * 180 / Math.PI) % 360 + 540) % 360 - 180;
  const tangageDegres = joueur.tangage * 180 / Math.PI;

  panneauF3.textContent = [
    'Minecraft 26.4 (Cubarium)',
    `${imagesParSeconde} fps`,
    '',
    `XYZ: ${joueur.x.toFixed(3)} / ${joueur.y.toFixed(5)} / ${joueur.z.toFixed(3)}`,
    `Block: ${Math.floor(joueur.x)} ${Math.floor(joueur.y)} ${Math.floor(joueur.z)}`,
    `Facing: ${orientation(dx, dz)} (${lacetDegres.toFixed(1)} / ${tangageDegres.toFixed(1)})`,
    '',
    vise ? `Targeted Block: ${vise.pos.join(', ')}` : 'Targeted Block: aucun',
    vise ? vise.nom : '',
  ].join('\n');
}

function entrerModeMinecraft() {
  modeMinecraft = true;
  joueur = creerJoueur(); // on repart toujours devant la structure
  afficherModeDeplacement();
  document.getElementById('visionneuse').classList.add('tuto3d-visionneuse--minecraft');
  document.getElementById('hudMinecraft').hidden = false;

  dernierTemps = performance.now();
  idBoucle = requestAnimationFrame(boucleMinecraft);
}

function sortirModeMinecraft() {
  modeMinecraft = false;
  touches.clear();
  cancelAnimationFrame(idBoucle);
  document.getElementById('visionneuse').classList.remove('tuto3d-visionneuse--minecraft');
  document.getElementById('hudMinecraft').hidden = true;
  if (panneauF3) basculerF3(); // on referme l'écran F3
  clearTimeout(minuteurLimite);
  document.getElementById('limiteMinecraft').hidden = true;
  demanderDessin(); // retour à la vue orbitale
}

/* =========================================================
   Onglets et panneaux
   ========================================================= */
function ouvrirPanneau(ongletChoisi) {
  document.querySelectorAll('[role="tab"]').forEach((onglet) => {
    const actif = onglet === ongletChoisi;
    onglet.setAttribute('aria-selected', String(actif));
    onglet.tabIndex = actif ? 0 : -1;
    onglet.classList.toggle('tuto3d-onglet--actif', actif);
    document.getElementById(onglet.getAttribute('aria-controls')).hidden = !actif;
  });
}

function fermerPanneaux() {
  document.querySelectorAll('[role="tab"]').forEach((onglet) => {
    onglet.setAttribute('aria-selected', 'false');
    onglet.classList.remove('tuto3d-onglet--actif');
    document.getElementById(onglet.getAttribute('aria-controls')).hidden = true;
  });
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Onglets ---
function surClicOnglet(e) {
  ouvrirPanneau(e.currentTarget);
}

function surToucheOnglets(e) {
  const onglets = [...document.querySelectorAll('[role="tab"]')];
  const index = onglets.indexOf(document.activeElement);
  if (index === -1) return;

  const cibles = {
    ArrowRight: (index + 1) % onglets.length,
    ArrowLeft: (index - 1 + onglets.length) % onglets.length,
    Home: 0,
    End: onglets.length - 1,
  };
  if (!(e.key in cibles)) return;

  e.preventDefault();
  const cible = onglets[cibles[e.key]];
  cible.focus();
  ouvrirPanneau(cible);
}

function surClicFermerPanneau(e) {
  const panneau = e.currentTarget.closest('[role="tabpanel"]');
  fermerPanneaux();
  document.querySelector(`[aria-controls="${panneau.id}"]`).focus();
}

// --- J'aime / Favori : un seul envoi à la fois ---
// Un double clic enverrait deux fois le formulaire : le 2e annulerait le 1er (aimer puis ne plus aimer)
function surEnvoiActions(e) {
  const formulaire = e.currentTarget;
  if (formulaire.dataset.envoiEnCours) {
    e.preventDefault();
    return;
  }
  formulaire.dataset.envoiEnCours = 'oui';
}

// Retour arrière depuis le cache du navigateur : on débloque le formulaire
function surAffichagePage() {
  delete document.querySelector('.tuto3d-actions__formulaire').dataset.envoiEnCours;
}

// --- Matériaux ---
function surClicVoirPlus(e) {
  const bouton = e.currentTarget;
  materiauxDeplies = !materiauxDeplies;
  bouton.setAttribute('aria-expanded', String(materiauxDeplies));
  bouton.textContent = materiauxDeplies ? bouton.dataset.texteDeplie : bouton.dataset.texteReplie;
  majMateriaux();
}

async function surClicCopier(e) {
  const bouton = e.currentTarget;
  const texteInitial = bouton.textContent;

  const lignes = [...document.querySelectorAll('#listeMateriaux tr')]
    .map((ligne) => ({
      nom: ligne.querySelector('.tuto3d-materiaux__nom').textContent,
      quantite: Number(ligne.querySelector('.tuto3d-materiaux__qte').textContent),
      stacks: ligne.querySelector('.tuto3d-materiaux__stacks').textContent,
    }))
    .filter((l) => l.quantite > 0)
    .map((l) => `${l.nom} : ${l.quantite} (${l.stacks} stacks)`);

  const titre = document.querySelector('.tuto3d-titre').textContent
    + (coucheActuelle ? ` – couche ${coucheActuelle}` : '');

  try {
    await navigator.clipboard.writeText([titre, ...lignes].join('\n'));
    bouton.textContent = 'Copié !';
  } catch {
    bouton.textContent = 'Copie impossible';
  }
  setTimeout(() => { bouton.textContent = texteInitial; }, 2000);
}

// --- Souris et clavier sur la vue 3D ---
function surPointeurBas(e) {
  if (e.button !== 0 || modeMinecraft) return;
  if (!estDansZoneMolette(e)) return; // hors de la zone en pointillés : on ne tourne pas le modèle
  glissement = { x: e.clientX, y: e.clientY };
  e.currentTarget.setPointerCapture(e.pointerId);
}

function surPointeurDeplace(e) {
  if (!glissement) return;
  tourner((e.clientX - glissement.x) * VITESSE_SOURIS, (e.clientY - glissement.y) * VITESSE_SOURIS);
  glissement = { x: e.clientX, y: e.clientY };
}

function surPointeurHaut(e) {
  glissement = null;
  if (e.currentTarget.hasPointerCapture(e.pointerId)) {
    e.currentTarget.releasePointerCapture(e.pointerId);
  }
}

// Vrai si la souris est dans la zone en pointillés (#zoneMolette) : seule cette zone
// fait tourner (glisser), zoomer (molette) et avancer (double-clic) le modèle.
// Zone cachée (plein écran, vue Minecraft, écran tactile) : toute la vue 3D compte.
function estDansZoneMolette(e) {
  const zone = document.getElementById('zoneMolette');
  if (!zone || getComputedStyle(zone).display === 'none') return true;
  const r = zone.getBoundingClientRect();
  return e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
}

function surMolette(e) {
  if (!modeMinecraft && !estDansZoneMolette(e)) return; // hors de la zone : la page défile normalement
  e.preventDefault(); // dans la zone : la page ne défile pas
  if (modeMinecraft) return;
  zoomer(Math.exp(e.deltaY * 0.001));
}

// La zone en pointillés se renforce quand la souris est dedans,
// et la main (curseur « grab ») n'apparaît que dans la zone
function surSurvolVisionneuse(e) {
  const zone = document.getElementById('zoneMolette');
  const dedans = e.type === 'pointermove' && estDansZoneMolette(e);
  zone.classList.toggle('tuto3d-zone-molette--active', dedans);
  e.currentTarget.style.cursor = dedans || glissement ? '' : 'default';
}

function surDoubleClic(e) {
  if (modeMinecraft || !estDansZoneMolette(e)) return;
  zoomer(1 / FACTEUR_ZOOM); // « avancer » vers la structure
}

function surToucheVisionneuse(e) {
  if (modeMinecraft) return; // le clavier sert alors à se déplacer
  const actions = {
    ArrowLeft:  () => tourner(-PAS_CLAVIER, 0),
    ArrowRight: () => tourner(PAS_CLAVIER, 0),
    ArrowUp:    () => tourner(0, -PAS_CLAVIER),
    ArrowDown:  () => tourner(0, PAS_CLAVIER),
    '+':        () => zoomer(1 / FACTEUR_ZOOM),
    '=':        () => zoomer(1 / FACTEUR_ZOOM),
    '-':        () => zoomer(FACTEUR_ZOOM),
  };
  if (actions[e.key]) {
    e.preventDefault(); // empêche la page de défiler avec les flèches
    actions[e.key]();
  }
}

// --- Boutons de la vue 3D ---
function surClicPleinEcran() {
  if (document.fullscreenElement) {
    document.exitFullscreen();
  } else {
    // Toute la scène passe en plein écran, pour garder les panneaux (matériaux…) devant la 3D
    document.getElementById('scene3d').requestFullscreen();
  }
}

function surChangementPleinEcran() {
  document.getElementById('btnPleinEcran').textContent =
    document.fullscreenElement ? 'Quitter le plein écran' : 'Plein écran';
  ajusterTailleCanvas();
  demanderDessin();
}

function surRedimensionnement() {
  ajusterTailleCanvas();
  demanderDessin();
}

function surClicRecentrer() {
  recentrerCamera();
}

function surClicZoomPlus() {
  zoomer(1 / FACTEUR_ZOOM);
}

function surClicZoomMoins() {
  zoomer(FACTEUR_ZOOM);
}

// --- Vue Minecraft ---
function surClicVueMinecraft() {
  // Cache le curseur : la souris oriente alors le regard (Échap pour sortir)
  document.getElementById('canvas3d').requestPointerLock();
}

function surChangementVerrouillage() {
  const verrouille = document.pointerLockElement === document.getElementById('canvas3d');
  if (verrouille && !modeMinecraft) entrerModeMinecraft();
  if (!verrouille && modeMinecraft) sortirModeMinecraft();
}

function surMouvementSouris(e) {
  if (!modeMinecraft) return;
  joueur.lacet += e.movementX * SENSIBILITE_SOURIS;
  joueur.tangage = Math.min(INCLINAISON_MAX, Math.max(-INCLINAISON_MAX,
    joueur.tangage + e.movementY * SENSIBILITE_SOURIS));
}

function surToucheEnfoncee(e) {
  if (!modeMinecraft || !TOUCHES_JEU.has(e.code)) return;
  e.preventDefault(); // évite le défilement de la page (Espace) et les raccourcis

  if (!e.repeat && e.code === 'KeyF') basculerVol();
  if (!e.repeat && e.code === 'KeyN') basculerNoClip();
  if (!e.repeat && e.code === 'F3') basculerF3();
  if (!e.repeat && e.code === 'Space') {
    // Double appui sur Espace : bascule marche / vol, comme en créatif
    if (e.timeStamp - dernierEspace < DELAI_DOUBLE_ESPACE) {
      basculerVol();
      dernierEspace = 0;
    } else {
      dernierEspace = e.timeStamp;
    }
  }
  touches.add(e.code);
}

function surToucheRelachee(e) {
  touches.delete(e.code);
}

function surPerteFocus() {
  touches.clear(); // évite qu'une touche reste « enfoncée » en changeant de fenêtre
}

// --- Mode économie de données ---
function surClicCharger3d(e) {
  e.currentTarget.hidden = true;
  afficherEtat('Chargement de l\'aperçu 3D…');
  initialiserVisionneuse();
}

// --- Mode tutoriel ---
function surClicLancerTuto(e) {
  e.currentTarget.hidden = true;
  document.getElementById('barreTuto').hidden = false;
  ouvrirPanneau(document.getElementById('onglet-materiaux'));
  afficherCouche(1);
  document.getElementById('btnCoucheSuivante').focus();
}

function surClicQuitterTuto() {
  quitterTutoriel();
}

function surClicCouchePrecedente() {
  afficherCouche(coucheActuelle - 1);
}

function surClicCoucheSuivante() {
  afficherCouche(coucheActuelle + 1);
}

function surChangementCurseur(e) {
  afficherCouche(Number(e.currentTarget.value));
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  // Onglets et panneaux
  document.querySelectorAll('[role="tab"]').forEach((onglet) => {
    onglet.addEventListener('click', surClicOnglet);
    onglet.addEventListener('keydown', surToucheOnglets);
  });
  document.querySelectorAll('[data-fermer-panneau]').forEach((bouton) => {
    bouton.addEventListener('click', surClicFermerPanneau);
  });

  // J'aime / Favori
  document.querySelector('.tuto3d-actions__formulaire').addEventListener('submit', surEnvoiActions);
  window.addEventListener('pageshow', surAffichagePage);

  // Matériaux (absents si la liste est vide)
  document.getElementById('btnVoirPlus')?.addEventListener('click', surClicVoirPlus);
  document.getElementById('btnCopier').addEventListener('click', surClicCopier);

  // Vue 3D
  const canvas = document.getElementById('canvas3d');
  canvas.addEventListener('pointerdown', surPointeurBas);
  canvas.addEventListener('pointermove', surPointeurDeplace);
  canvas.addEventListener('pointerup', surPointeurHaut);
  canvas.addEventListener('pointercancel', surPointeurHaut);
  canvas.addEventListener('wheel', surMolette, { passive: false });
  canvas.addEventListener('pointermove', surSurvolVisionneuse);
  canvas.addEventListener('pointerleave', surSurvolVisionneuse);
  canvas.addEventListener('dblclick', surDoubleClic);
  canvas.addEventListener('keydown', surToucheVisionneuse);

  document.getElementById('btnPleinEcran').addEventListener('click', surClicPleinEcran);
  document.getElementById('btnRecentrer').addEventListener('click', surClicRecentrer);
  document.getElementById('btnZoomPlus').addEventListener('click', surClicZoomPlus);
  document.getElementById('btnZoomMoins').addEventListener('click', surClicZoomMoins);
  document.addEventListener('fullscreenchange', surChangementPleinEcran);

  // Vue Minecraft
  document.getElementById('btnVueMinecraft').addEventListener('click', surClicVueMinecraft);
  document.addEventListener('pointerlockchange', surChangementVerrouillage);
  document.addEventListener('mousemove', surMouvementSouris);
  document.addEventListener('keydown', surToucheEnfoncee);
  document.addEventListener('keyup', surToucheRelachee);
  window.addEventListener('blur', surPerteFocus);
  window.addEventListener('resize', surRedimensionnement);

  // Mode économie de données
  document.getElementById('btnCharger3d').addEventListener('click', surClicCharger3d);

  // Mode tutoriel
  document.getElementById('btnLancerTuto').addEventListener('click', surClicLancerTuto);
  document.getElementById('btnQuitterTuto').addEventListener('click', surClicQuitterTuto);
  document.getElementById('btnCouchePrecedente').addEventListener('click', surClicCouchePrecedente);
  document.getElementById('btnCoucheSuivante').addEventListener('click', surClicCoucheSuivante);
  document.getElementById('curseurCouche').addEventListener('input', surChangementCurseur);
}

/* =========================================================
   Chargement de la structure 3D
   ========================================================= */
// Remplace les cases grises de la liste des matériaux par la texture du bloc
// (mêmes textures que la vue 3D, déjà téléchargées)
function afficherIconesMateriaux(ressources) {
  document.querySelectorAll('.tuto3d-materiaux tr[data-bloc]').forEach((ligne) => {
    const caseGrise = ligne.querySelector('span.tuto3d-materiaux__icone');
    const adresse = caseGrise && ressources.getIconeBloc(ligne.dataset.bloc);
    if (!adresse) return; // bloc inconnu : la case grise reste

    const icone = document.createElement('img');
    icone.src = adresse;
    icone.alt = '';
    icone.width = 24;
    icone.height = 24;
    icone.className = 'tuto3d-materiaux__icone';
    caseGrise.replaceWith(icone);
  });
}

async function initialiserVisionneuse() {
  const canvas = document.getElementById('canvas3d');
  gl = canvas.getContext('webgl');
  if (!gl) {
    afficherEtat('Ton navigateur ne permet pas d\'afficher la 3D (WebGL indisponible).');
    return;
  }

  try {
    const adresseFichier = document.getElementById('visionneuse').dataset.fichier;

    const [ressources, donnees] = await Promise.all([
      chargerRessources(),
      fetch(adresseFichier).then((reponse) => {
        if (!reponse.ok) throw new Error(`Fichier .nbt introuvable : ${adresseFichier}`);
        return reponse.arrayBuffer();
      }),
    ]);

    // Deepslate lit le .nbt lui-même (compressé ou non)
    const nbt = NbtFile.read(new Uint8Array(donnees));
    // Les fichiers des versions récentes de Minecraft (« id » au lieu de « Name ») sont acceptés aussi
    structureComplete = Structure.fromNbt(normaliserStructureDeepslate(nbt.root));
    taille = [...structureComplete.getSize()];

    rendu = new StructureRenderer(gl, structureComplete, ressources);
    try {
      afficherIconesMateriaux(ressources);
    } catch (erreur) {
      console.error(erreur); // icônes absentes : les cases grises restent, la 3D s'affiche quand même
    }
    estSolide = creerGrilleCollision(structureComplete);
    ajusterTailleCanvas();
    recentrerCamera();

    document.getElementById('curseurCouche').max = taille[1];
    document.getElementById('btnLancerTuto').disabled = false;
    // La vue Minecraft demande une souris et un clavier (pas de tactile seul)
    const btnVueMinecraft = document.getElementById('btnVueMinecraft');
    btnVueMinecraft.disabled = false;
    btnVueMinecraft.hidden = !('requestPointerLock' in canvas) || !matchMedia('(any-pointer: fine)').matches;
    afficherEtat('');
  } catch (erreur) {
    console.error(erreur);
    afficherEtat('Impossible d\'afficher l\'aperçu 3D de cette construction.');
  }
}

// Mode économie de données : on attend un clic avant de télécharger la 3D
function demarrerVisionneuse() {
  if (document.getElementById('visionneuse').dataset.chargement === 'clic') {
    document.getElementById('btnCharger3d').hidden = false;
    afficherEtat('Mode économie de données : la vue 3D (quelques Mo) se charge à la demande.');
  } else {
    initialiserVisionneuse();
  }
}

/* =========================================================
   Fenêtre « Signaler » (<dialog> de tuto3D.php)
   ========================================================= */
function initialiserSignalement() {
  const fenetre = document.getElementById('signaler');
  // Pas de fenêtre (visiteur, auteur…) ou navigateur trop ancien : le lien recharge la page
  if (!fenetre || typeof fenetre.showModal !== 'function') return;

  const ouvrir = () => {
    if (fenetre.open) fenetre.close(); // ouverte par PHP : on la rouvre en vraie fenêtre modale
    fenetre.showModal();
  };

  document.querySelector('[data-ouvrir-signalement]')?.addEventListener('click', (e) => {
    e.preventDefault();
    ouvrir();
  });
  fenetre.querySelector('[data-fermer-signalement]').addEventListener('click', (e) => {
    e.preventDefault();
    fenetre.close();
  });
  // Clic sur le voile autour de la fenêtre : on ferme
  fenetre.addEventListener('click', (e) => {
    if (e.target === fenetre) fenetre.close();
  });

  // La précision devient obligatoire avec le motif « Autre »
  const precision = document.getElementById('precisionSignalement');
  fenetre.querySelectorAll('input[name="motif"]').forEach((choix) => {
    choix.addEventListener('change', () => {
      precision.required = choix.value === 'Autre';
    });
  });

  // Après une connexion ou une erreur, la page arrive avec la fenêtre ouverte
  if (fenetre.hasAttribute('open')) ouvrir();
}

window.addEventListener('load', setupListeners);
window.addEventListener('load', initialiserSignalement);
window.addEventListener('load', demarrerVisionneuse);
