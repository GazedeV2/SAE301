<?php
/**
 * Icône de poubelle en pixels, la même sur tout le site (celle du bouton « Supprimer mon compte »).
 * Le couvercle s'ouvre quand on survole le bouton qui la contient (voir .icone-poubelle dans style.css).
 * $classe : classe en plus, pour régler la taille ou la position selon la page.
 */
function afficherIconePoubelle(string $classe = ''): void
{
    ?>
    <svg class="icone-poubelle <?= $classe ?>" viewBox="0 -4 16 20" width="22" height="26" aria-hidden="true" focusable="false" shape-rendering="crispEdges">
        <g class="icone-poubelle__couvercle">
            <rect x="6" y="1" width="4" height="1" fill="#222222"/>
            <rect x="2" y="2" width="12" height="3" fill="#222222"/>
            <rect x="3" y="3" width="10" height="1" fill="#c7c7c7"/>
        </g>
        <rect x="3" y="5" width="10" height="10" fill="#222222"/>
        <rect x="4" y="6" width="8" height="8" fill="#bdbdbd"/>
        <rect x="4" y="6" width="1" height="8" fill="#d8d8d8"/>
        <rect x="6" y="7" width="1" height="6" fill="#7d7d7d"/>
        <rect x="9" y="7" width="1" height="6" fill="#7d7d7d"/>
    </svg>
    <?php
}
