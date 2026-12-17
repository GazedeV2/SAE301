import { BlockDefinition, BlockModel, Identifier, TextureAtlas } from './bibliotheques3d.js';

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
  };
}
