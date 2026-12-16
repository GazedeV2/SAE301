/**
 * Prépare la détection des collisions pour une structure.
 * Renvoie une fonction estSolide(x, y, z) qui dit si le bloc à ces coordonnées
 * (entières) bloque le joueur.
 *
 * Simplifications par rapport à Minecraft :
 * - tout bloc solide est un cube plein (dalles, escaliers, barrières, vitres…) ;
 * - un sol invisible se trouve sous la structure (y < 0) pour ne pas tomber dans le vide.
 */

// Blocs que l'on traverse (noms sans « minecraft: »)
const TRAVERSABLES = new Set([
  'air', 'cave_air', 'void_air', 'structure_void', 'light',
  'short_grass', 'grass', 'tall_grass', 'fern', 'large_fern', 'dead_bush',
  'seagrass', 'tall_seagrass', 'kelp', 'kelp_plant', 'water', 'lava', 'fire', 'soul_fire',
  'redstone_wire', 'tripwire', 'vine', 'glow_lichen', 'sugar_cane', 'cobweb', 'lever', 'ladder',
  'dandelion', 'poppy', 'blue_orchid', 'allium', 'azure_bluet', 'oxeye_daisy', 'cornflower',
  'lily_of_the_valley', 'wither_rose', 'torchflower', 'sunflower', 'lilac', 'rose_bush', 'peony',
  'brown_mushroom', 'red_mushroom', 'wheat', 'carrots', 'potatoes', 'beetroots', 'snow',
  'nether_portal', 'end_portal', 'hanging_roots', 'spore_blossom', 'pink_petals',
  'weeping_vines', 'weeping_vines_plant', 'twisting_vines', 'twisting_vines_plant',
]);

// Familles de blocs traversables, reconnues par la fin de leur nom
const FINS_TRAVERSABLES = [
  'torch', '_sapling', '_tulip', '_button', '_pressure_plate', 'sign', '_banner',
  'carpet', 'rail', '_coral', '_coral_fan',
];

// Portes, trappes et portillons : traversables seulement quand ils sont ouverts
const FINS_OUVRABLES = ['_door', '_trapdoor', '_fence_gate'];

function estTraversable(nom, proprietes) {
  if (TRAVERSABLES.has(nom)) return true;
  if (FINS_TRAVERSABLES.some((fin) => nom.endsWith(fin))) return true;
  if (FINS_OUVRABLES.some((fin) => nom.endsWith(fin))) return proprietes.open === 'true';
  return false;
}

export function creerGrilleCollision(structure) {
  const [tx, ty, tz] = structure.getSize();
  const grille = new Uint8Array(tx * ty * tz); // 1 = bloc solide
  const indice = (x, y, z) => (x * ty + y) * tz + z;

  for (const bloc of structure.getBlocks()) {
    const [x, y, z] = bloc.pos;
    if (!estTraversable(bloc.state.getName().path, bloc.state.getProperties())) {
      grille[indice(x, y, z)] = 1;
    }
  }

  return function estSolide(x, y, z) {
    if (y < 0) return true; // sol invisible
    if (x < 0 || z < 0 || x >= tx || y >= ty || z >= tz) return false;
    return grille[indice(x, y, z)] === 1;
  };
}
