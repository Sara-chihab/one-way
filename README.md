# One-Way — Backend du développeur A

**One Way** est une plateforme de location de voitures en aller simple au Maroc, développée par l'équipe **Waymakers**.

Ce dépôt contient le backend Laravel 12 du développeur A : migrations, enums, middleware de rôles, routes client/admin, domaine Booking (tarification, disponibilité, réservation, validation identité, paiement client, clés, retour), création du paiement loueur au retour, dashboard admin, gestion des stations, seeders de démonstration et tests.

C'est une couche à copier dans un projet Laravel 12 neuf (starter kit Inertia + React), pas un projet complet : le framework lui-même s'installe avec Composer.

## Installation

```bash
laravel new one-way
cd one-way
```

Choisir : React, Pest ou PHPUnit, base MySQL (ou SQLite pour tester).

Copier le backend de A, puis exécuter :

```bash
php artisan migrate:fresh --seed
php artisan test
```

## Comment ça marche

| Étape | Qui | Endroit |
|---|---|---|
| Identité | Client | POST /client/identite |
| Devis | Client | POST /client/reservations/devis |
| Réservation | Client | POST /client/reservations |
| Validation identité | Agent | ValidateIdentity |
| Validation paiement client | Agent | ConfirmPayment |
| Remise des clés | Agent | ReleaseKeys |
| Clôture du retour | Agent | CloseReturn |
| Paiement loueur | Automatique | CreatePayoutFromReturn |

## Choix techniques et métier

- 1 jour = 10 heures.
- Acompte de 30 %.
- Une voiture « ville » est déposable uniquement dans sa ville.
- Une voiture ne peut pas être réservée deux fois.
- Un agent ne peut agir que sur sa station.
- Un refus d'identité annule la réservation et libère la voiture.
- Les paramètres sont dans `config/oneway.php`.

## Contenu

- `docs/contrats.md` : contrats des pages et actions.
- `docs/TACHES_DEV_A.md` : tâches J1 à J4.
- `app/`, `config/`, `database/`, `routes/`, `tests/` : code backend.