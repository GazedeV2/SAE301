// Blocs qui ne sont pas à poser (mêmes que dans analyserStructure.js)
const BLOCS_IGNORES = new Set([
  'minecraft:air',
  'minecraft:cave_air',
  'minecraft:void_air',
  'minecraft:structure_void',
  'minecraft:jigsaw',
]);

/**
 * Compte les blocs d'une seule couche de la structure.
 * Renvoie { 'minecraft:oak_planks': 128, ... }
 */
export function compterBlocsCouche(structure, couche) {
  const compteurs = {};

  for (const bloc of structure.getBlocks()) {
    if (bloc.pos[1] !== couche - 1) continue;

    const nom = bloc.state.getName().toString();
    if (BLOCS_IGNORES.has(nom)) continue;

    compteurs[nom] = (compteurs[nom] ?? 0) + 1;
  }
  return compteurs;
}
