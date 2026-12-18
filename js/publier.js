// Bibliothèque de lecture NBT (gère seule les fichiers compressés en gzip)
import { read } from 'https://cdn.jsdelivr.net/npm/nbtify@2.2.0/+esm';
// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { analyserStructure } from './analyserStructure.js?v=1';
import { normaliserStructure } from './normaliserStructure.js?v=1';

/* =========================================================
   Données partagées entre les gestionnaires
   ========================================================= */
const TYPES_IMAGE = ['image/jpeg', 'image/png', 'image/webp'];

// Limites lues dans les attributs data-* du formulaire (fixées par le PHP)
let limites = { tailleMaxNbt: 0, tailleMaxImage: 0, nbMaxCaptures: 0 };

// Promesse de l'analyse .nbt en cours (null si aucune)
let analyseEnCours = null;

/* =========================================================
   Fonctions utilitaires
   ========================================================= */
function echapper(texte) {
  const div = document.createElement('div');
  div.textContent = texte;
  return div.innerHTML;
}

function afficherAnalyse(html, erreur = false) {
  const zone = document.getElementById('analyseNbt');
  zone.innerHTML = html;
  zone.classList.toggle('analyse-nbt--erreur', erreur);
  zone.hidden = false;
}

function viderResultatNbt() {
  document.getElementById('blocs').value = '';
  document.getElementById('taille').value = '';
  document.getElementById('apercuNbt').hidden = true;
}

/* =========================================================
   Aperçu 3D du fichier .nbt
   ========================================================= */
// Contenu du dernier fichier accepté, et vrai une fois la 3D chargée une première fois
let donneesApercu = null;
let apercuCharge = false;

function afficherEtatApercu(message) {
  const etat = document.getElementById('etatApercu');
  etat.textContent = message;
  etat.hidden = message === '';
}

async function lancerApercu() {
  document.getElementById('btnApercu').hidden = true;
  afficherEtatApercu('Chargement de l\'aperçu 3D…');
  try {
    // Le moteur 3D (Deepslate) n'est téléchargé que s'il sert
    const { afficherApercu } = await import('./apercuStructure.js');
    await afficherApercu(document.getElementById('canvasApercu'), donneesApercu);
    apercuCharge = true;
    afficherEtatApercu('');
  } catch (erreur) {
    console.error(erreur);
    afficherEtatApercu('Impossible d\'afficher l\'aperçu 3D de ce fichier.');
  }
}

function preparerApercu(donnees) {
  donneesApercu = donnees;
  const zone = document.getElementById('apercuNbt');
  zone.hidden = false;

  // Mode économie de données : on attend un clic avant de charger la 3D
  if (zone.dataset.chargement === 'clic' && !apercuCharge) {
    afficherEtatApercu('');
    document.getElementById('btnApercu').hidden = false;
    return;
  }
  lancerApercu();
}

function surClicApercu() {
  lancerApercu();
}

function refuserNbt(message) {
  document.getElementById('fichierNbt').value = '';
  viderResultatNbt();
  afficherAnalyse(`<p>${message}</p>`, true);
}

async function analyserFichierNbt(fichier) {
  viderResultatNbt();

  if (!fichier.name.toLowerCase().endsWith('.nbt')) {
    return refuserNbt('Le fichier doit avoir l\'extension .nbt.');
  }
  if (fichier.size > limites.tailleMaxNbt) {
    return refuserNbt('Le fichier dépasse 2 Mo.');
  }

  afficherAnalyse('<p>Analyse du fichier…</p>');

  try {
    const donnees = await fichier.arrayBuffer();
    const nbt = await read(donnees.slice(0)); // copie : l'aperçu 3D relit le fichier ensuite
    // Les fichiers des versions récentes de Minecraft (« id » au lieu de « Name ») sont acceptés aussi
    const { dimensions, taille, blocs, total } = analyserStructure(normaliserStructure(nbt.data));

    if (total === 0) {
      return refuserNbt('Cette structure ne contient aucun bloc.');
    }

    document.getElementById('blocs').value = JSON.stringify(blocs);
    document.getElementById('taille').value = taille;

    // Liste des blocs, du plus utilisé au moins utilisé
    const lignes = Object.entries(blocs)
      .sort((a, b) => b[1] - a[1])
      .map(([nom, nb]) => `<li>${echapper(nom.replace(/^minecraft:/, ''))} : ${nb.toLocaleString('fr-FR')}</li>`)
      .join('');

    afficherAnalyse(`
      <p><strong>${echapper(fichier.name)}</strong></p>
      <p>${dimensions.join(' × ')} blocs · taille ${taille.toLowerCase()}
         · ${total.toLocaleString('fr-FR')} blocs à poser · ${Object.keys(blocs).length} types</p>
      <details>
        <summary>Voir la liste des blocs</summary>
        <ul>${lignes}</ul>
      </details>`);
    preparerApercu(donnees);
  } catch (erreur) {
    console.error(erreur);
    refuserNbt(erreur instanceof Error && erreur.message.startsWith('Ce fichier')
      ? erreur.message
      : 'Impossible de lire ce fichier .nbt.');
  }
}

function afficherApercus(input, conteneur, maximum) {
  conteneur.querySelectorAll('img').forEach((img) => URL.revokeObjectURL(img.src));
  conteneur.innerHTML = '';

  const fichiers = [...input.files];
  const problemes = [];

  if (fichiers.length > maximum) {
    problemes.push(`${maximum} image(s) maximum.`);
  }
  if (fichiers.some((f) => !TYPES_IMAGE.includes(f.type))) {
    problemes.push('Formats acceptés : JPG, PNG, WebP.');
  }
  if (fichiers.some((f) => f.size > limites.tailleMaxImage)) {
    problemes.push(`${limites.tailleMaxImage / 1024 / 1024} Mo maximum par image.`);
  }

  if (problemes.length) {
    input.value = '';
    conteneur.innerHTML = `<p class="apercus__erreur" role="alert">${problemes.join(' ')}</p>`;
    return;
  }

  fichiers.forEach((fichier) => {
    const img = document.createElement('img');
    img.src = URL.createObjectURL(fichier);
    img.alt = fichier.name;
    conteneur.append(img);
  });
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Glisser-déposer sur les zones de dépôt ---
function surSurvolDepot(e) {
  e.preventDefault();
  e.currentTarget.classList.add('depot--survol');
}

function surSortieDepot(e) {
  e.currentTarget.classList.remove('depot--survol');
}

function surDepotFichier(e) {
  e.preventDefault();
  const zone  = e.currentTarget;
  const input = zone.querySelector('input[type="file"]');
  zone.classList.remove('depot--survol');

  // Un seul fichier si le champ n'est pas « multiple »
  const transfert = new DataTransfer();
  const fichiers  = [...e.dataTransfer.files];
  (input.multiple ? fichiers : fichiers.slice(0, 1)).forEach((f) => transfert.items.add(f));
  input.files = transfert.files;

  // Déclenche le même traitement qu'une sélection classique
  input.dispatchEvent(new Event('change'));
}

// --- Fichier .nbt choisi ---
function surChangementNbt(e) {
  const fichier = e.currentTarget.files[0];
  if (!fichier) return;
  analyseEnCours = analyserFichierNbt(fichier).finally(() => { analyseEnCours = null; });
}

// --- Images choisies ---
function surChangementMiniature(e) {
  afficherApercus(e.currentTarget, document.getElementById('apercuMiniature'), 1);
}

function surChangementCaptures(e) {
  // En modification, les anciennes captures gardées comptent dans la limite
  const gardees = document.querySelectorAll('[data-capture-existante]:not(:checked)').length;
  afficherApercus(e.currentTarget, document.getElementById('apercuCaptures'), limites.nbMaxCaptures - 1 - gardees);
}

// --- Envoi du formulaire : la publication exige un .nbt analysé ---
// (en modification, les blocs déjà enregistrés suffisent si aucun nouveau fichier n'est déposé)
async function surEnvoiFormulaire(e) {
  if (e.submitter?.value !== 'publier') return; // le brouillon part directement

  const formulaire = e.currentTarget;
  const blocs = document.getElementById('blocs');
  const nouveauFichier = document.getElementById('fichierNbt').files.length > 0;
  const blocsExistants = formulaire.dataset.blocsExistants === '1';

  if (analyseEnCours) {
    e.preventDefault();
    await analyseEnCours;
    if (blocs.value) formulaire.requestSubmit(e.submitter);
    return;
  }
  if (!blocs.value && (nouveauFichier || !blocsExistants)) {
    e.preventDefault();
    afficherAnalyse('<p>Ajoute un fichier .nbt valide avant de publier.</p>', true);
    document.getElementById('analyseNbt').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  const formulaire = document.getElementById('formPublier');

  limites = {
    tailleMaxNbt:   Number(formulaire.dataset.tailleMaxNbt),
    tailleMaxImage: Number(formulaire.dataset.tailleMaxImage),
    nbMaxCaptures:  Number(formulaire.dataset.nbMaxCaptures),
  };

  document.querySelectorAll('[data-depot]').forEach((zone) => {
    zone.addEventListener('dragover', surSurvolDepot);
    zone.addEventListener('dragleave', surSortieDepot);
    zone.addEventListener('drop', surDepotFichier);
  });

  document.getElementById('fichierNbt').addEventListener('change', surChangementNbt);
  document.getElementById('btnApercu').addEventListener('click', surClicApercu);
  document.getElementById('miniature').addEventListener('change', surChangementMiniature);
  document.getElementById('captures').addEventListener('change', surChangementCaptures);
  formulaire.addEventListener('submit', surEnvoiFormulaire);
}

window.addEventListener('load', setupListeners);
