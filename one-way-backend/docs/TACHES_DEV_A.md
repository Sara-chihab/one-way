# Tâches backend du développeur A — état et fichiers

Légende : ✅ livré dans ce dépôt · ➡️ à faire par B / en binôme

## J1 — Fondations
| Tâche | Fichiers |
|---|---|
| ✅ Migrations (schéma complet) | `database/migrations/2026_12_01_00000{1..6}_*.php` |
| ✅ Enums (statuts) | `app/Enums/UserRole.php`, `app/Domain/*/Enums/*` |
| ✅ EnsureRole | `app/Http/Middleware/EnsureRole.php` (alias `role` dans `AppServiceProvider`) |
| ✅ Routes par espace | `routes/web.php`, `routes/client.php`, `routes/admin.php`, `routes/agent_booking.php` |
| ✅ AppServiceProvider | alias middleware, policies, événement `BookingReturned` |
| ✅ Trait User | `app/Models/Concerns/HasOneWayProfile.php` + `scripts/patch-user-model.php` |
| ➡️ Auth (starter kit) | en binôme avec B |
| ➡️ RoleAccessTest (J1) | `tests/Feature/RoleAccessTest.php` livré, à relire avec B |

## J2 — Réservation client
| Tâche | Fichiers |
|---|---|
| ✅ PricingService | `app/Domain/Booking/Services/PricingService.php` |
| ✅ AvailabilityService | `app/Domain/Booking/Services/AvailabilityService.php` |
| ✅ CreateBooking | `app/Domain/Booking/Actions/CreateBooking.php` |
| ✅ Wizard + BookingController | `app/Http/Controllers/Client/*`, `app/Http/Requests/Client/*` |
| ✅ Devis serveur | `POST /client/reservations/devis` |

## J3 — Validation, clés, retour, admin
| Tâche | Fichiers |
|---|---|
| ✅ ValidateIdentity | `app/Domain/Booking/Actions/ValidateIdentity.php`, `ValidateIdentityRequest` |
| ✅ ReleaseKeys | `app/Domain/Booking/Actions/ReleaseKeys.php`, `ReleaseKeysRequest` |
| ✅ CloseReturn + événement BookingReturned | `CloseReturn.php`, `app/Domain/Booking/Events/BookingReturned.php` |
| ✅ Création du paiement loueur au retour | `app/Domain/Payout/Listeners/CreatePayoutFromReturn.php` |
| ✅ Page Agent/Bookings (données) | `app/Http/Controllers/Agent/BookingOpsController.php` |
| ✅ Dashboard admin | `AdminDashboardController`, `NetworkStatsService` |
| ✅ Stations (CRUD + performance) | `StationController`, `StationRequest`, `StationStatsService` |

## J4 — Sécurité, corrections, tests
| Tâche | Fichiers |
|---|---|
| ✅ Contrôle de station des agents | `app/Domain/Booking/Concerns/ChecksAgentStation.php` |
| ✅ Policy réservation | `app/Policies/BookingPolicy.php` |
| ✅ Verrou anti double réservation | `lockForUpdate()` dans `CreateBooking` |
| ✅ Limitation de débit | `throttle` sur identité, devis, réservation |
| ✅ Tests de tarification | `tests/Unit/PricingServiceTest.php` |
| ✅ Tests du parcours | `tests/Feature/BookingFlowTest.php` |
| ✅ Données de démo pour le Playwright de B | `database/seeders/*` (mot de passe `password`) |

## Comptes de démonstration (après `migrate:fresh --seed`)
| Rôle | Email |
|---|---|
| Admin | admin@oneway.ma |
| Agent (station 1 à 7) | agent1@oneway.ma … agent7@oneway.ma (agent2 = Maarif) |
| Loueur | loueur@oneway.ma |
| Client | client@oneway.ma (identité sans scans : à compléter dans l’étape 1) |
| Clients de démo | salma@demo.ma, imane@demo.ma, omar@demo.ma |
