// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { Structure } from './bibliotheques3d.js?v=1';

/**
 * Renvoie une copie de la structure qui ne garde que les couches 1 à `couche`
 * (la couche 1 est la plus basse, y = 0).
 */
export function structureJusquA(structure, couche) {
  const partielle = new Structure(structure.getSize());

  for (const bloc of structure.getBlocks()) {
    if (bloc.pos[1] < couche) {
      partielle.addBlock(bloc.pos, bloc.state.getName(), bloc.state.getProperties(), bloc.nbt);
    }
  }
  return partielle;
}
