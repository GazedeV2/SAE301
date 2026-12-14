<?php
/**
 * Transforme une durée en minutes en texte lisible : « ~45 min », « ~1 h », « ~2 h 30 ».
 */
function formaterDuree(?int $minutes): ?string
{
    if (!$minutes) {
        return null;
    }
    if ($minutes < 60) {
        return "~$minutes min";
    }
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return $m ? "~$h h " . str_pad((string) $m, 2, '0', STR_PAD_LEFT) : "~$h h";
}