# Contrats entre les tranches (côté A)

Modifiés par PR seulement. Si une page a besoin d’une prop absente, on met à jour ce fichier dans la même PR.
**Aucun montant n’est calculé côté React** : on utilise `POST /client/reservations/devis`.

Convention : les clés JSON sont en camelCase. Les erreurs de validation arrivent dans `errors` (Inertia).
Les messages de succès arrivent dans la session flash `success` (à partager via `HandleInertiaRequests`, B).

---

## Client/Wizard (propriétaire A) — `GET /client/reservation` (route `client.wizard`)

Props reçues :

```ts
stations: Record<string /* ville */, { id:number; name:string; city:string; address:string|null; isAirport:boolean; freeCars:number }[]>
cities: string[]
cars: { id:number; model:string; description:string; pricePerHour:number; stationId:number;
        available:boolean; rentalMode:'ville'|'national'; homeCity:string }[]
pricing: { hourly:true; hoursPerDay:number; depositRate:number }
identity: { complete:boolean; firstName:string|null; lastName:string|null; phone:string|null;
            documents:{ cin:boolean; permis:boolean } }
```

Actions :

| Action | Route | Corps |
|---|---|---|
| Enregistrer l’identité (étape 1) | `POST /client/identite` (`client.identity`) | multipart : `first_name`, `last_name`, `phone`, `cin` (fichier), `permis` (fichier) |
| Obtenir un devis | `POST /client/reservations/devis` (`client.bookings.quote`) | JSON : `car_id`, `duration_value`, `duration_unit` (`h`\|`j`), `payment_option` |
| Réserver (étape 5) | `POST /client/reservations` (`client.bookings.store`) | `car_id`, `pickup_station_id`, `return_station_id`, `duration_value`, `duration_unit`, `payment_option` (`surplace`\|`acompte`\|`total`) → redirection vers `client.bookings.show` |

Réponse du devis :

```json
{ "hours": 20, "price_per_hour": 55, "total": 1100, "pay_now": 330, "remaining": 770,
  "payment_option": "acompte", "currency": "MAD" }
```

Clés d’erreur possibles : `identity`, `car_id`, `return_station_id`, `duration_value`, et les champs du formulaire.

Règles métier appliquées par le serveur : voiture « ville » → dépose dans sa ville uniquement ;
1 jour = 10 h ; acompte = 30 % ; un client doit avoir nom, prénom, téléphone, CIN et permis avant de réserver.

## Client/Confirmation (A) — `GET /client/reservations/{booking}` (`client.bookings.show`)

```ts
booking: { id; reference:string; status:'attente'|'cours'|'finie'|'annulee'; statusLabel:string;
  car:{ id; model; description; pricePerHour }; pickupStation:{ id; name; city }; returnStation:{ id; name; city };
  durationValue; durationUnit:'h'|'j'; hours; total; payNow; remaining;
  paymentOption:'surplace'|'acompte'|'total'; identityValidated:boolean; paymentValidated:boolean;
  keysReleased:boolean; startsAt:string|null; endsAt:string|null }
```

---

## Agent/Bookings (A) — `GET /agent/reservations` (`agent.bookings.index`)

Filtres (query string) : `tab` = `all`\|`identity`\|`payment`\|`ongoing`, `q` = recherche. Admin : `station=ID`.

```ts
station: { id; name; city }
bookings: { id; reference; client:string; car:string; type:'depart'|'retour'; from:string; to:string;
            identityValidated:boolean; paymentValidated:boolean; prepaid:boolean; progress:0|33|66|100; total:number;
            nextAction: { key:'validate_identity'|'confirm_payment'|'release_keys'|'close_return'; label:string } | null }[]
counts: { all; identity; payment; ongoing }
filters: { tab:string; q:string }
```

Actions (toutes `POST`, redirection `back()` + flash `success`) :

| Clé `nextAction` | Route | Corps |
|---|---|---|
| `validate_identity` | `/agent/reservations/{id}/identite` (`agent.bookings.identity`) | `decision`=`approve`\|`reject`, `reason` (obligatoire si `reject`) |
| `confirm_payment` | `/agent/reservations/{id}/paiement` (`agent.bookings.payment`) | — |
| `release_keys` | `/agent/reservations/{id}/cles` (`agent.bookings.keys`) | `notes` (optionnel) |
| `close_return` | `/agent/reservations/{id}/retour` (`agent.bookings.return`) | `notes` (optionnel) |

Un agent n’agit que sur sa station (403 sinon). Les clés exigent identité ET paiement validés.
La clôture du retour émet `BookingReturned` → création du paiement loueur (statut `due`).

---

## Admin/Overview (A) — `GET /admin` (`admin.overview`)

```ts
kpis: { monthRevenue:number; activeRentals:number; fleetTotal:number; fleetOwners:number;
        activeStations:number; saturatedStations:number; pendingValidation:number }
monthlyRevenue: { month:string /* 'YYYY-MM' */; revenue:number }[]   // 10 derniers mois
flows: { route:string /* 'Casablanca → Marrakech' */; count:number }[]
```

## Admin/Stations (A) — `GET /admin/stations` (`admin.stations.index`)

```ts
stations: { id; name; city; address:string|null; capacity; isActive:boolean; carsPresent; carsFree;
            occupancy:number /* % */; rentals:number; revenue:number; state:'saturee'|'presque_vide'|'normal' }[]
alerts: (même forme que stations, uniquement saturée / presque vide)
```

Actions : `POST /admin/stations`, `PUT /admin/stations/{id}`, `DELETE /admin/stations/{id}`
Corps : `name`, `city`, `address?`, `capacity`, `latitude?`, `longitude?`, `is_airport?`, `is_active?`.
Clé d’erreur à la suppression : `station`.

---

## Ce que A attend de B

- Pages Inertia : `Client/Wizard`, `Client/Confirmation`, `Agent/Bookings`, `Admin/Overview`, `Admin/Stations` côté A ;
  `Welcome` pour la route `/`.
- Routes de B : `loueur.onboarding` et `agent.dashboard` (utilisées par la redirection `/dashboard`, avec repli si absentes).
- `FleetController` (admin) : la route `admin.fleet.index` s’active automatiquement s’il existe.
- B remplace `DocumentStorage` / `DocumentPolicy` / `CommissionService` (versions minimales fournies par A pour que tout tourne).
