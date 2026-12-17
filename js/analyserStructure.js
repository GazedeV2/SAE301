/**
 * Analyse le contenu d'un fichier .nbt de bloc de structure (Java Edition)
 * déjà décodé par NBTify.
 *
 * Format attendu : { size: [x, y, z], palette: [{ Name }], blocks: [{ state, pos }] }
 * (certains fichiers ont « palettes » : plusieurs variantes, on prend la première).
 *
 * Renvoie { dimensions: [x, y, z], taille: 'Petite'|'Moyenne'|'Grande',
 *           blocs: { 'minecraft:stone': 12, ... }, total }
 */

// Blocs qui ne sont pas à poser
const BLOCS_IGNORES = new Set([
  'minecraft:air',
  'minecraft:cave_air',
  'minecraft:void_air',
  'minecraft:structure_void',
  'minecraft:jigsaw',
]);

export function analyserStructure(racine) {
  const size    = racine?.size;
  const palette = racine?.palette ?? racine?.palettes?.[0];
  const blocks  = racine?.blocks;

  if (!Array.isArray(size) || size.length !== 3 || !Array.isArray(palette) || !Array.isArray(blocks)) {
    throw new Error("Ce fichier n'est pas une structure Minecraft (fichier .nbt d'un bloc de structure).");
  }

  // NBTify enveloppe les entiers (Int32…) : Number() les convertit
  const dimensions = size.map(Number);

  const blocs = {};
  let total = 0;
  for (const bloc of blocks) {
    const nom = palette[Number(bloc.state)]?.Name;
    if (typeof nom !== 'string' || BLOCS_IGNORES.has(nom)) continue;
    blocs[nom] = (blocs[nom] ?? 0) + 1;
    total++;
  }

  // Doit correspondre à listesChoix()['tailles'] côté PHP.
  // Paliers choisis par le groupe : petite jusqu'à 32 blocs, moyenne jusqu'à 64, grande au-delà (pas de maximum)
  const plusGrandCote = Math.max(...dimensions);
  const taille = plusGrandCote <= 32 ? 'Petite' : plusGrandCote <= 64 ? 'Moyenne' : 'Grande';

  return { dimensions, taille, blocs, total };
}
