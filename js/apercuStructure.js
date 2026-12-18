// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { NbtFile, Structure, StructureRenderer } from './bibliotheques3d.js?v=1';
import { chargerRessources } from './chargerRessources.js?v=2'; // ?v= : changer le numéro à chaque modification du fichier (cache)
import { creerMatriceVue } from './creerMatriceVue.js?v=1';
import { normaliserStructureDeepslate } from './normaliserStructure.js?v=1';

/* =========================================================
   Aperçu 3D d'un fichier .nbt (page publier.php)
   Même moteur que tuto3D.php (Deepslate), en plus simple :
   on fait tourner la structure en la glissant, sans zoom ni mode tutoriel.
   ========================================================= */
const VITESSE_SOURIS  = 0.01;               // radians par pixel glissé
const INCLINAISON_MAX = Math.PI / 2 - 0.05; // évite de passer sous la structure

let gl = null;
let rendu = null;                 // StructureRenderer de Deepslate
let taille = [1, 1, 1];           // dimensions [x, y, z] de la structure
let camera = { inclinaison: 0.6, rotation: 0.8, distance: 10 };
let glissement = null;            // dernière position de la souris pendant un glisser
let dessinPrevu = false;
let promesseRessources = null;    // textures chargées une seule fois, au premier aperçu

function dessiner() {
  dessinPrevu = false;
  gl.clearColor(0, 0, 0, 0); // fond transparent : on voit le fond de la carte
  gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
  rendu.drawStructure(creerMatriceVue(camera, taille));
}

function demanderDessin() {
  if (!rendu || dessinPrevu) return;
  dessinPrevu = true;
  requestAnimationFrame(dessiner);
}

function ajusterTailleCanvas() {
  if (!rendu) return;
  const canvas = gl.canvas;
  const ratio = window.devicePixelRatio || 1;
  canvas.width = Math.round(canvas.clientWidth * ratio);
  canvas.height = Math.round(canvas.clientHeight * ratio);
  rendu.setViewport(0, 0, canvas.width, canvas.height);
  demanderDessin();
}

// Rotation au glisser (souris et doigt)
function surPointeurBas(e) {
  if (e.button !== 0) return;
  glissement = { x: e.clientX, y: e.clientY };
  e.currentTarget.setPointerCapture(e.pointerId);
}

function surPointeurDeplace(e) {
  if (!glissement) return;
  camera.rotation += (e.clientX - glissement.x) * VITESSE_SOURIS;
  camera.inclinaison = Math.min(INCLINAISON_MAX,
    Math.max(-INCLINAISON_MAX, camera.inclinaison + (e.clientY - glissement.y) * VITESSE_SOURIS));
  glissement = { x: e.clientX, y: e.clientY };
  demanderDessin();
}

function surPointeurHaut() {
  glissement = null;
}

// Au clavier : flèches pour tourner
function surTouche(e) {
  const pas = { ArrowLeft: [-0.15, 0], ArrowRight: [0.15, 0], ArrowUp: [0, -0.15], ArrowDown: [0, 0.15] }[e.key];
  if (!pas) return;
  e.preventDefault();
  camera.rotation += pas[0];
  camera.inclinaison = Math.min(INCLINAISON_MAX, Math.max(-INCLINAISON_MAX, camera.inclinaison + pas[1]));
  demanderDessin();
}

function preparerCanvas(canvas) {
  gl = canvas.getContext('webgl');
  if (!gl) {
    throw new Error('WebGL indisponible');
  }
  canvas.addEventListener('pointerdown', surPointeurBas);
  canvas.addEventListener('pointermove', surPointeurDeplace);
  canvas.addEventListener('pointerup', surPointeurHaut);
  canvas.addEventListener('pointercancel', surPointeurHaut);
  canvas.addEventListener('keydown', surTouche);
  window.addEventListener('resize', ajusterTailleCanvas);
}

/**
 * Affiche la structure contenue dans « donnees » (contenu du fichier .nbt) dans le canvas.
 * Peut être appelée plusieurs fois : la nouvelle structure remplace l'ancienne.
 */
export async function afficherApercu(canvas, donnees) {
  if (!gl) {
    preparerCanvas(canvas);
  }
  promesseRessources ??= chargerRessources();
  const ressources = await promesseRessources;

  // Deepslate lit le .nbt lui-même (compressé ou non)
  const nbt = NbtFile.read(new Uint8Array(donnees));
  const structure = Structure.fromNbt(normaliserStructureDeepslate(nbt.root));
  taille = [...structure.getSize()];

  if (rendu) {
    rendu.setStructure(structure);
  } else {
    rendu = new StructureRenderer(gl, structure, ressources);
  }

  // Caméra placée pour voir toute la structure
  const rayon = Math.hypot(...taille) / 2;
  camera = { inclinaison: 0.6, rotation: 0.8, distance: rayon * 1.8 + 2 };
  ajusterTailleCanvas();
}
