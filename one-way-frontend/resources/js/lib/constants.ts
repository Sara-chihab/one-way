import type { DurationUnit } from '@/types/enums';

export const CITIES = ['Agadir', 'Casablanca', 'Rabat', 'Marrakech', 'Tanger', 'Fès', 'Oujda'] as const;
export const DURATION_UNITS: { value: DurationUnit; label: string; max: number }[] = [
  { value: 'hour', label: 'Heures', max: 23 },
  { value: 'day', label: 'Jours', max: 30 },
];
export const PREPAY_RATE = 0.3;      // 30 % prépaiement (affichage seulement)
export const DAILY_FACTOR = 0.75;    // aperçu : jour = 24 h × 75 % — le vrai tarif vient du serveur
export const WIZARD_STEPS = ['Informations', 'Documents', 'Trajet', 'Voiture', 'Récapitulatif'] as const;
