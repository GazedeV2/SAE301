<?php
require_once __DIR__ . '/../config/constantes.php';
require_once __DIR__ . '/e.php';

/**
 * Tableau d'une section de la page « Tutoriels » de l'espace admin
 * (presets officiels ou tutoriels de la communauté), avec Modifier et Supprimer.
 * $avecAuteur : ajoute la colonne « Auteur » (tutoriels de la communauté).
 */
function afficherTableauTutorielsAdmin(array $tutoriels, string $jeton, bool $avecAuteur): void
{
    $statuts = [
        STATUT_PUBLIE    => ['Publié', 'etat--visible'],
        STATUT_BROUILLON => ['Brouillon', 'etat--brouillon'],
        STATUT_MASQUE    => ['Masqué', 'etat--masque'],
    ];
    ?>
    <div class="tableau-admin">
      <table>
        <thead>
          <tr>
            <th scope="col"><span class="sr-only">Miniature</span></th>
            <th scope="col">Nom</th>
            <?php if ($avecAuteur): ?>
              <th scope="col">Auteur</th>
            <?php endif; ?>
            <th scope="col">Dimension</th>
            <th scope="col">Difficulté</th>
            <th scope="col">Vidéo</th>
            <th scope="col">Visites</th>
            <th scope="col">Statut</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody data-liste-tutoriels>
          <?php foreach ($tutoriels as $t):
              $id = (int) $t['idCreation'];
              [$texteStatut, $classeStatut] = $statuts[$t['statut']] ?? [$t['statut'], ''];
              $estPublie = $t['statut'] === STATUT_PUBLIE; ?>
            <tr data-nom="<?= e(mb_strtolower($t['titre'] . ' ' . ($avecAuteur ? $t['pseudo'] : ''))) ?>">
              <td>
                <?php if ($t['apercuUrl']): ?>
                  <img src="../<?= e($t['apercuUrl']) ?>" alt="" class="presets__miniature" width="40" height="40" loading="lazy">
                <?php else: ?>
                  <span class="presets__miniature presets__miniature--vide" aria-hidden="true"></span>
                <?php endif; ?>
              </td>
              <td><a href="../tuto3D.php?id=<?= $id ?>"><?= e($t['titre']) ?></a></td>
              <?php if ($avecAuteur): ?>
                <td><?= e($t['pseudo']) ?></td>
              <?php endif; ?>
              <td><?= e($t['dimension'] ?? '—') ?></td>
              <td><?= e($t['difficulte'] ?? '—') ?></td>
              <td>
                <?php if ($t['lienVideo']): ?>
                  <span class="video video--oui">Oui</span>
                <?php else: ?>
                  <span class="video video--manquante">Aucune</span>
                <?php endif; ?>
              </td>
              <td><?= $estPublie ? number_format((int) $t['nbVisites'], 0, ',', ' ') : '—' ?></td>
              <td><span class="etat <?= $classeStatut ?>"><?= e($texteStatut) ?></span></td>
              <td class="presets__actions">
                <a href="../publier.php?id=<?= $id ?>" class="btn-action btn-action--neutre"
                   aria-label="Modifier : <?= e($t['titre']) ?>">Modifier</a>
                <form method="post" action="presets.php" class="decision"
                      data-confirmer="Supprimer définitivement « <?= e($t['titre']) ?> » et ses fichiers ?<?= $avecAuteur ? ' Son auteur sera prévenu.' : '' ?>">
                  <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <button type="submit" name="action" value="supprimer" class="btn-action btn-action--danger"
                          aria-label="Supprimer : <?= e($t['titre']) ?>">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="bloc-admin__vide" data-aucun-resultat hidden>Aucun tutoriel de cette section ne correspond à ta recherche.</p>
    </div>
    <?php
}
