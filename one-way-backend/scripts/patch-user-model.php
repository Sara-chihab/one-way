<?php

/**
 * Ajoute le trait HasOneWayProfile au modèle User du starter kit.
 * Usage : php scripts/patch-user-model.php app/Models/User.php
 */

$file = $argv[1] ?? 'app/Models/User.php';

if (! is_file($file)) {
    fwrite(STDERR, "Fichier introuvable : $file\n");
    exit(1);
}

$code = file_get_contents($file);

if (str_contains($code, 'HasOneWayProfile')) {
    echo "User.php déjà patché.\n";
    exit(0);
}

copy($file, $file . '.bak');

// 1) import
$code = str_replace(
    'namespace App\Models;',
    'namespace App\Models;' . "\n\n" . 'use App\Models\Concerns\HasOneWayProfile;',
    $code
);

// 2) trait dans la classe : "use HasFactory, Notifiable;" -> "use HasFactory, Notifiable, HasOneWayProfile;"
$patched = preg_replace_callback(
    '/(\n[ \t]+use\s+[^;{]*\bHasFactory\b[^;{]*);/',
    fn ($m) => $m[1] . ', HasOneWayProfile;',
    $code,
    1,
    $count
);

if ($count !== 1) {
    fwrite(STDERR, "Impossible de patcher automatiquement. Ajoutez à la main dans la classe User :\n");
    fwrite(STDERR, "    use \\App\\Models\\Concerns\\HasOneWayProfile;\n");
    file_put_contents($file, $code);
    exit(2);
}

file_put_contents($file, $patched);
echo "User.php patché (sauvegarde : User.php.bak).\n";
