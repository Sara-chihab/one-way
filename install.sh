#!/usr/bin/env bash
# Installe le backend One-Way (dev A) dans un projet Laravel 12 avec starter kit Inertia + React.
# Usage : ./install.sh /chemin/vers/le/projet-laravel
set -euo pipefail

TARGET="${1:-}"
SRC="$(cd "$(dirname "$0")" && pwd)"

if [ -z "$TARGET" ] || [ ! -f "$TARGET/artisan" ]; then
  echo "Usage : ./install.sh /chemin/vers/le/projet-laravel  (le dossier doit contenir 'artisan')"
  exit 1
fi

# Sauvegarde des fichiers du starter kit qui vont être remplacés
for f in routes/web.php app/Providers/AppServiceProvider.php database/seeders/DatabaseSeeder.php; do
  if [ -f "$TARGET/$f" ] && [ ! -f "$TARGET/$f.bak" ]; then
    cp "$TARGET/$f" "$TARGET/$f.bak"
  fi
done

for d in app config database routes tests docs; do
  mkdir -p "$TARGET/$d"
  cp -R "$SRC/$d/." "$TARGET/$d/"
done

php "$SRC/scripts/patch-user-model.php" "$TARGET/app/Models/User.php" || true

echo
echo "Fichiers copiés. Étapes suivantes (dans $TARGET) :"
echo "  1. configurer .env (base de données)"
echo "  2. php artisan migrate:fresh --seed"
echo "  3. php artisan test"
echo "  4. php artisan route:list --name=client   (vérifier les routes)"
