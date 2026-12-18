/**
 * Accepte les deux formats de fichiers .nbt de structure.
 *
 * Jusqu'à Minecraft 26.1, chaque bloc de la palette s'écrit { Name, Properties }.
 * Les versions plus récentes (26.2 et après) écrivent { id, properties }.
 * Le site (et la bibliothèque 3D Deepslate) lit l'ancien format : on recopie
 * donc « id » dans « Name » et « properties » dans « Properties » quand il le faut.
 * Les fichiers à l'ancien format ne sont pas modifiés.
 */

// --- Fichier lu par NBTify (publier.js) : objets JavaScript simples ---
export function normaliserStructure(racine) {
  const palettes = racine?.palette ? [racine.palette] : (racine?.palettes ?? []);
  for (const palette of palettes) {
    if (!Array.isArray(palette)) continue;
    for (const bloc of palette) {
      if (bloc && bloc.Name === undefined && bloc.id !== undefined) {
        bloc.Name = bloc.id;
      }
      if (bloc && bloc.Properties === undefined && bloc.properties !== undefined) {
        bloc.Properties = bloc.properties;
      }
    }
  }
  return racine;
}

// --- Fichier lu par Deepslate (tuto.js) : objets NbtCompound / NbtList ---
function normaliserPaletteDeepslate(palette) {
  for (let i = 0; i < palette.length; i++) {
    const bloc = palette.getCompound(i);
    if (!bloc.has('Name') && bloc.has('id')) {
      bloc.set('Name', bloc.get('id'));
    }
    if (!bloc.has('Properties') && bloc.has('properties')) {
      bloc.set('Properties', bloc.get('properties'));
    }
  }
}

export function normaliserStructureDeepslate(racine) {
  if (racine.has('palette')) {
    normaliserPaletteDeepslate(racine.getList('palette'));
  }
  if (racine.has('palettes')) {
    const palettes = racine.getList('palettes');
    for (let i = 0; i < palettes.length; i++) {
      normaliserPaletteDeepslate(palettes.getList(i));
    }
  }
  return racine;
}
