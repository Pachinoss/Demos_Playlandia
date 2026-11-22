<?php
$dibujos = [
    'coffee' =>
        '<path d="M6 11h17v12a6 6 0 0 1-6 6h-5a6 6 0 0 1-6-6ZM23 12h3a5 5 0 0 1 0 10h-3M6 32h21M11 4v3M18 3v4"/>',
    'juice' =>
        '<path d="m10 12 2 20h14l2-20ZM12 17h14M21 12l3-8h6"/><path d="M4 9a7 7 0 0 1 12 0M5 10l5-5"/>',
    'water' =>
        '<path d="M20 3s-11 13-11 21a11 11 0 0 0 22 0C31 16 20 3 20 3Z"/><path d="M14 25a6 6 0 0 0 6 6"/>',
    'cake' =>
        '<path d="M7 18h26v15H7ZM7 24h26M9 18V11h22v7M20 11V7"/><path d="M20 7c-5-1-3-5 0-6 3 2 4 5 0 6Z"/>',
    'croissant' =>
        '<path d="M7 28C-1 16 8 7 16 12l4 10 4-10c8-5 17 4 9 16l-9 4h-8ZM12 11l5 19M28 11l-5 19M5 22l10 6M35 22l-10 6"/>',
    'toast' => '<path d="M9 16C-1 5 40 1 32 16v18H9Z"/><path d="M15 16v12h11V16"/>',
    'sandwich' => '<path d="m5 29 14-21 16 21ZM7 34h26M11 24h18M16 29l4-3 4 3"/>',
]; ?>
<svg width="35" height="35" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $dibujos[
    $nombre
] ?? $dibujos['coffee'] ?></svg>
