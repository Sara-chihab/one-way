// Montants stockés en centimes ; affichage en dirhams.
export const formatMAD = (centimes: number): string =>
    new Intl.NumberFormat('fr-MA', { style: 'currency', currency: 'MAD', maximumFractionDigits: 0 })
        .format(centimes / 100);

export const formatDate = (iso: string | null): string =>
    iso ? new Intl.DateTimeFormat('fr-MA', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(iso)) : '—';
