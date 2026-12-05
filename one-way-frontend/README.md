# One-Way — Frontend Dev A (React + Inertia + TypeScript)

Copier `resources/` et `docs/contrats.md` dans votre projet Laravel 12 (starter kit React), puis `npm install && npm run dev`.

Fichiers Dev A : Pages/Client/*, Pages/Agent/Bookings, Pages/Admin/{Overview,Stations},
Components/domain/{StationCard,BookingSummary,StepBar}, hooks/useBookingWizard, lib/{pricing,validators}.

Fichiers marqués « Propriétaire : B » (Components/ui, StatusBadge, SpaceLayout, lib/format.ts, app.css) = versions
minimales pour que tout compile : à remplacer par celles de Dev B.

Le prix affiché est une estimation ; le calcul final est dans PricingService (Laravel).
