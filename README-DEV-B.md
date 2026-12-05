# One-Way — Livrables Développeur B

Ce dossier contient le travail du Développeur B, à copier dans le projet Laravel 12 + Inertia + React
(les chemins reprennent exactement ceux du projet). Il ne contient pas le projet complet.

## Contenu

| Domaine | Fichiers |
|---|---|
| Flotte | `app/Domain/Fleet/*` (CarStatus, PublishCar, ValidateOwnerDocuments) |
| Paiements loueurs | `app/Domain/Payout/*` (PayoutStatus, CommissionService, ConfirmRecovery, PayOwner) |
| Documents | `app/Domain/Identity/Services/DocumentStorage.php`, `DocumentController`, `DocumentPolicy`, `StoreDocumentRequest` |
| Espace loueur | `app/Http/Controllers/Loueur/*`, `PublishCarRequest`, `routes/loueur.php` |
| Espace agent | `app/Http/Controllers/Agent/*`, `routes/agent.php` |
| Admin (flotte) | `app/Http/Controllers/Admin/FleetController.php` |
| Frontend | `resources/js/Pages/{Loueur,Agent,Admin}`, `Components/{ui,domain,layout}`, `hooks/usePolling.ts`, `lib/format.ts`, `types/enums.ts` |
| Tests | `tests/Unit/CommissionServiceTest.php`, `tests/Feature/{DocumentUploadTest,PayoutFlowTest}.php`, `tests/Browser/loueur-publication.spec.ts` |

## Dépendances à valider avec le Développeur A (avant intégration)

1. **Migrations** : tables `cars` (owner_id, station_id, brand, model, plate, year, price_per_hour, rental_mode, status),
   `payouts` (owner_id, booking_id, car_id, station_id, amount, status, recovered_at, paid_at), `documents`
   (owner_type, owner_id, type, mime, disk_path, verified_at, verified_by), et `users.station_id`.
2. **Modèles** : relations `User::documents()`, `Car::documents()`, `Car::station()`, `Car::owner()`, `Payout::owner()`, `Payout::car()`.
   Casts `status` vers les enums `CarStatus` et `PayoutStatus`.
3. **Enum `Role`** (`App\Enums\Role`) avec les valeurs `client`, `loueur`, `agent`, `admin`.
4. **Routes** : ajouter dans `routes/web.php` les lignes `require __DIR__.'/loueur.php';`, `require __DIR__.'/agent.php';`,
   et dans `routes/admin.php` la route `Route::get('/flotte', [FleetController::class, 'index'])->name('admin.fleet');`.
5. **Ziggy** : `composer require tightenco/ziggy` ou `tightenco/ziggy` selon la version, pour la fonction `route()` côté React.
6. **Factories** : `DocumentFactory`, `PayoutFactory`, `StationFactory`, utilisées par les tests.

## Ce qui n'est pas encore vérifié

Ce code n'a pas été exécuté. Avant de l'intégrer :
- lancer `php artisan test` et corriger les erreurs de noms de classes ou de relations ;
- lancer `npm run build` et `npx tsc --noEmit` ;
- adapter le compte de test `loueur@oneway.test` et le mot de passe aux seeders du projet.

## Git

```bash
git checkout main && git pull
git checkout -b feature/dev-b-loueur-agent-flotte

# copier les fichiers du dossier dev-B dans le projet, puis :
git add .
git commit -m "feat(loueur): onboarding et publication de voiture"
git commit -m "feat(flotte): statuts, validation des documents par l’agent"
git commit -m "feat(paiement): confirmation de récupération et paiement du loueur"
git commit -m "feat(agent): tableau de bord temps réel et paiements loueurs"
git commit -m "feat(admin): page flotte nationale"
git commit -m "test: documents, paiements loueurs, commission"

git push -u origin feature/dev-b-loueur-agent-flotte
```

Ouvrir une Pull Request vers `main`, la faire relire par le Développeur A, puis la fusionner en « squash ».
