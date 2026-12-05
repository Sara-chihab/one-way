# Contrats Inertia — tranche Dev A

Montants en **centimes**. Routes Laravel à créer par Dev A dans `routes/client.php`, `routes/admin.php` (et agent côté ops client).

## Client/Wizard
Props : `stations: Station[]`, `cars: WizardCar[]`, `pricing: { hourly, rentalMode }`
Action : `POST /client/reservations` (multipart) — champs : `first_name, last_name, phone, cin, license, pickup_station_id, dropoff_station_id, car_id, duration, unit ('hour'|'day'), starts_at`
Succès : redirection vers `Client/Confirmation`.

## Client/Confirmation
Props : `booking: Booking`

## Agent/Bookings
Props : `bookings: Booking[]`, `stationId: number`
Actions (POST, sans corps) : `/agent/reservations/{id}/identite`, `/cles`, `/retour`

## Admin/Overview
Props : `kpis { revenue, bookings, activeCars, occupancyRate (0..1) }`, `revenueByDay { date 'YYYY-MM-DD', amount }[]`, `stations { id, name, city, bookings, revenue }[]`

## Admin/Stations
Props : `stations: Station[]`
Actions : `POST /admin/stations`, `PUT /admin/stations/{id}`, `DELETE /admin/stations/{id}` — champs : `name, city, address, latitude, longitude, capacity`

## Props partagées (HandleInertiaRequests — B)
`auth.user`, `flash.success`, `flash.error`, `errors`
