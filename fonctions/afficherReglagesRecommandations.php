<?php
require_once __DIR__ . '/e.php';

/**
 * Rappel des préférences qui servent aux recommandations (niveau et thèmes favoris),
 * avec un formulaire repliable pour les modifier sans quitter la page tutoriels.
 * Ce sont les mêmes réglages que dans parametres-compte.php.
 *
 * $action      : adresse du formulaire (garde les filtres de la page)
 * $enregistre  : true juste après un enregistrement (affiche un message de confirmation)
 */
function afficherReglagesRecommandations(
    ?string $niveau,
    array $themes,
    array $difficultes,
    array $categories,
    string $jeton,
    string $action,
    bool $enregistre
): void {
    ?>
    <div class="prefs">
      <p class="prefs__rappel">
        Selon tes préférences :
        <span class="prefs__valeur"><strong>Niveau</strong> <?= e($niveau ?: 'non renseigné') ?></span>
        <span class="prefs__valeur"><strong>Thèmes</strong> <?= e($themes ? implode(', ', $themes) : 'aucun') ?></span>
      </p>

      <?php if ($enregistre): ?>
        <p class="prefs__message" role="status">Tes préférences ont été enregistrées.</p>
      <?php endif; ?>

      <details class="prefs__details">
        <summary class="filtre">Modifier mes préférences</summary>

        <form class="prefs__formulaire" method="post" action="<?= e($action) ?>">
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="preferences">

          <label class="prefs__champ">
            <span class="prefs__nom">Ton niveau</span>
            <select name="niveau" class="filtre">
              <option value="">Non renseigné</option>
              <?php foreach ($difficultes as $difficulte): ?>
                <option value="<?= e($difficulte) ?>" <?= $difficulte === $niveau ? 'selected' : '' ?>><?= e($difficulte) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <fieldset class="prefs__champ prefs__themes">
            <legend class="prefs__nom">Tes thèmes favoris</legend>
            <div class="prefs__cases">
              <?php foreach ($categories as $categorie): ?>
                <label class="prefs__case">
                  <input type="checkbox" name="themes[]" value="<?= e($categorie) ?>"
                         <?= in_array($categorie, $themes, true) ? 'checked' : '' ?>>
                  <span><?= e($categorie) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <button type="submit" class="filtre filtre--actif">Enregistrer</button>
        </form>
      </details>
    </div>
    <?php
}
