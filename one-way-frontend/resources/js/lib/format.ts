// Propriétaire : B (fourni ici pour que le projet compile)
export const formatMAD = (cents: number) =>
  new Intl.NumberFormat('fr-MA', { style: 'currency', currency: 'MAD', maximumFractionDigits: 0 }).format(cents / 100);

export const formatDate = (iso: string) =>
  new Intl.DateTimeFormat('fr-FR', { dateStyle: 'medium', timeStyle: 'short', timeZone: 'Africa/Casablanca' }).format(new Date(iso));

export const formatDuration = (n: number, unit: 'hour' | 'day') =>
  unit === 'hour' ? `${n} h` : `${n} jour${n > 1 ? 's' : ''}`;
