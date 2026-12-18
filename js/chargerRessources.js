// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { BlockDefinition, BlockModel, Identifier, TextureAtlas } from './bibliotheques3d.js?v=1';

/**
 * Charge les textures et modèles des blocs de Minecraft (dépôt misode/mcmeta)
 * et les met au format attendu par le StructureRenderer de Deepslate.
 */
// Version de Minecraft figée : une mise à jour du jeu ne change pas l'affichage sans qu'on le décide.
// Pour passer à une autre version, il suffit de modifier ce numéro (tags « <version>-summary » et « <version>-atlas » du dépôt).
const VERSION_MINECRAFT = '26.4';
const MCMETA = 'https://raw.githubusercontent.com/misode/mcmeta/';

async function chargerJson(chemin) {
  const reponse = await fetch(MCMETA + chemin);
  if (!reponse.ok) {
    throw new Error(`Ressource introuvable : ${chemin}`);
  }
  return reponse.json();
}

function chargerImage(chemin) {
  return new Promise((resoudre, rejeter) => {
    const image = new Image();
    image.crossOrigin = 'anonymous'; // nécessaire pour lire les pixels de l'atlas
    image.addEventListener('load', () => resoudre(image));
    image.addEventListener('error', () => rejeter(new Error(`Image introuvable : ${chemin}`)));
    image.src = MCMETA + chemin;
  });
}

export async function chargerRessources() {
  const [definitions, modeles, coordonnees, imageAtlas] = await Promise.all([
    chargerJson(`${VERSION_MINECRAFT}-summary/assets/block_definition/data.min.json`),
    chargerJson(`${VERSION_MINECRAFT}-summary/assets/model/data.min.json`),
    chargerJson(`${VERSION_MINECRAFT}-atlas/all/data.min.json`),
    chargerImage(`${VERSION_MINECRAFT}-atlas/all/atlas.png`),
  ]);

  // Définitions des blocs (quel modèle selon les propriétés)
  const blockDefinitions = {};
  for (const [id, donnees] of Object.entries(definitions)) {
    blockDefinitions[`minecraft:${id}`] = BlockDefinition.fromJson(donnees);
  }

  // Depuis les versions 26.x, certaines textures (verres teintés…) sont des objets
  // { sprite, force_translucent } au lieu d'un simple nom : on garde le nom (« sprite »),
  // seul format que comprennent Deepslate et les icônes des matériaux
  for (const donnees of Object.values(modeles)) {
    for (const [cle, texture] of Object.entries(donnees.textures ?? {})) {
      if (texture && typeof texture === 'object') {
        donnees.textures[cle] = texture.sprite;
      }
    }
  }

  // Modèles 3D, « aplatis » pour intégrer ceux dont ils héritent
  const blockModels = {};
  for (const [id, donnees] of Object.entries(modeles)) {
    blockModels[`minecraft:${id}`] = BlockModel.fromJson(donnees);
  }
  const fournisseurModeles = { getBlockModel: (id) => blockModels[id.toString()] ?? null };
  Object.values(blockModels).forEach((modele) => modele.flatten(fournisseurModeles));

  // Atlas : une seule grande image contenant toutes les textures.
  // Deepslate exige des dimensions en puissances de 2 (ex. 2048 × 4096) :
  // on agrandit le canvas, l'espace ajouté reste transparent.
  const puissanceDeDeux = (n) => 2 ** Math.ceil(Math.log2(n));
  const canvas = document.createElement('canvas');
  canvas.width = puissanceDeDeux(imageAtlas.width);
  canvas.height = puissanceDeDeux(imageAtlas.height);
  const contexte = canvas.getContext('2d');
  contexte.drawImage(imageAtlas, 0, 0);
  const pixels = contexte.getImageData(0, 0, canvas.width, canvas.height);

  // Position de chaque texture dans l'atlas (en fraction de 0 à 1)
  const positions = {};
  for (const [id, [u, v, largeur, hauteur]] of Object.entries(coordonnees)) {
    // Textures animées : on ne garde que la première image (carrée)
    const hauteurUtile = (largeur !== hauteur && id.startsWith('block/')) ? largeur : hauteur;
    positions[Identifier.create(id).toString()] = [
      u / pixels.width,
      v / pixels.height,
      (u + largeur) / pixels.width,
      (v + hauteurUtile) / pixels.height,
    ];
  }
  const atlas = new TextureAtlas(pixels, positions);

  return {
    getBlockDefinition: (id) => blockDefinitions[id.toString()] ?? null,
    getBlockModel: fournisseurModeles.getBlockModel,
    getTextureUV: (id) => atlas.getTextureUV(id),
    getTextureAtlas: () => atlas.getTextureAtlas(),
    getBlockFlags: () => ({ opaque: false }),
    getBlockProperties: () => null,
    getDefaultBlockProperties: () => null,
    // Icône d'un bloc pour la liste des matériaux (image en data URL, ou null)
    getIconeBloc: (id) => iconeBloc(id, definitions, modeles, coordonnees, imageAtlas),
  };
}

/* =========================================================
   Icônes des blocs (liste des matériaux)
   ========================================================= */

// Feuillages et herbes : gris dans l'atlas, le jeu les colore en vert
const TEINTE_VEGETATION = '#5f9b3a';
const TEXTURES_TEINTEES = /(?<!cherry_|azalea_)leaves|^block\/(short_grass|tall_grass|fern|large_fern|vine|lily_pad)/;

// « minecraft:block/stone » → « block/stone »
const sansEspaceDeNom = (id) => id.replace(/^minecraft:/, '');

// Textures d'un modèle, en comptant celles des modèles dont il hérite
function texturesModele(idModele, modeles) {
  let textures = {};
  let modele = modeles[sansEspaceDeNom(idModele)];
  while (modele) {
    textures = { ...modele.textures, ...textures }; // le modèle enfant l'emporte
    modele = modele.parent ? modeles[sansEspaceDeNom(modele.parent)] : null;
  }
  return textures;
}

// Premier modèle du bloc (état par défaut ou premier morceau)
function premierModele(definition) {
  if (!definition) return null;
  const variante = definition.variants
    ? Object.values(definition.variants)[0]
    : definition.multipart?.[0]?.apply;
  return (Array.isArray(variante) ? variante[0] : variante)?.model ?? null;
}

function iconeBloc(idBloc, definitions, modeles, coordonnees, imageAtlas) {
  const nom = idBloc.replace(/^[a-z0-9_.-]+:/, '');
  const idModele = premierModele(definitions[nom]);
  if (!idModele) return null;

  // Texture la plus représentative : côté, sinon particules, sinon la première
  const textures = texturesModele(idModele, modeles);
  let texture = ['all', 'side', 'particle', 'texture', 'top', 'end']
    .map((cle) => textures[cle]).find(Boolean) ?? Object.values(textures)[0];

  // « #side » renvoie vers une autre clé du même modèle
  for (let i = 0; texture?.startsWith('#') && i < 5; i++) {
    texture = textures[texture.slice(1)];
  }
  if (!texture) return null;
  texture = sansEspaceDeNom(texture);

  const position = coordonnees[texture];
  if (!position) return null;

  // Découpe de la texture dans l'atlas (16 × 16 en général)
  const [u, v, largeur] = position;
  const canvas = document.createElement('canvas');
  canvas.width = largeur;
  canvas.height = largeur;
  const contexte = canvas.getContext('2d');
  contexte.drawImage(imageAtlas, u, v, largeur, largeur, 0, 0, largeur, largeur);

  if (TEXTURES_TEINTEES.test(texture)) {
    contexte.globalCompositeOperation = 'multiply';
    contexte.fillStyle = TEINTE_VEGETATION;
    contexte.fillRect(0, 0, largeur, largeur);
    // On remet la transparence d'origine (feuilles ajourées)
    contexte.globalCompositeOperation = 'destination-in';
    contexte.drawImage(imageAtlas, u, v, largeur, largeur, 0, 0, largeur, largeur);
  }
  return canvas.toDataURL();
}
