<?php
// Redirige vers Penguin (Tailscale Funnel, HTTPS public) — l'ancien pont Azure n'existe plus
header("Access-Control-Allow-Origin: https://www.ezechielkouakou.fr");

$video = $_GET['v'] ?? '';
if (empty($video)) die("Pas de video");

header("Location: https://penguin.tailc4a1d9.ts.net/" . $video);
exit;
