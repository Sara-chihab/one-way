import type { WizardData } from '@/hooks/useBookingWizard';

export type Errors = Record<string, string>;
const MA_PHONE = /^(?:\+212|0)[5-7]\d{8}$/;
const MAX_FILE = 5 * 1024 * 1024;
const OK_TYPES = ['image/jpeg', 'image/png', 'application/pdf'];

export function validateFile(file: File | null, label: string): string | null {
  if (!file) return `${label} : ajoutez un scan.`;
  if (!OK_TYPES.includes(file.type)) return `${label} : formats acceptés JPG, PNG ou PDF.`;
  if (file.size > MAX_FILE) return `${label} : 5 Mo maximum.`;
  return null;
}

/** Confort utilisateur uniquement : le serveur revalide tout (Form Requests). */
export function validateStep(step: number, d: WizardData): Errors {
  const e: Errors = {};
  if (step === 0) {
    if (!d.lastName.trim()) e.lastName = 'Le nom est obligatoire.';
    if (!d.firstName.trim()) e.firstName = 'Le prénom est obligatoire.';
    if (!MA_PHONE.test(d.phone.replace(/\s/g, ''))) e.phone = 'Numéro marocain invalide (ex. 0612345678).';
  }
  if (step === 1) {
    const c = validateFile(d.cin, 'CIN'); if (c) e.cin = c;
    const p = validateFile(d.license, 'Permis'); if (p) e.license = p;
  }
  if (step === 2) {
    if (!d.city) e.city = 'Choisissez une ville.';
    if (!d.pickupStationId) e.pickupStationId = 'Choisissez une station de départ.';
    if (!d.dropoffStationId) e.dropoffStationId = 'Choisissez une station de dépose.';
    if (!(d.duration >= 1)) e.duration = 'Durée minimale : 1.';
  }
  if (step === 3 && !d.carId) e.carId = 'Choisissez une voiture.';
  return e;
}
