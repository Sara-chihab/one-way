import { CarStatus, PayoutStatus } from '@/types/enums';

const map: Record<string, [string, string]> = {
    validation: ['En validation', 'bg-amber-100 text-amber-800'],
    dispo: ['Disponible', 'bg-emerald-100 text-emerald-800'],
    reservee: ['Réservée', 'bg-blue-100 text-blue-900'],
    loue: ['En location', 'bg-slate-200 text-slate-700'],
    hors_service: ['Hors service', 'bg-red-100 text-red-800'],
    due: ['À récupérer', 'bg-amber-100 text-amber-800'],
    recuperee: ['À payer', 'bg-blue-100 text-blue-900'],
    payee: ['Payé', 'bg-emerald-100 text-emerald-800'],
};

export default function StatusBadge({ status }: { status: CarStatus | PayoutStatus | string }) {
    const [label, cls] = map[status] ?? [status, 'bg-slate-100 text-slate-700'];
    return <span className={`inline-block rounded-md px-2.5 py-1 text-xs font-bold ${cls}`}>{label}</span>;
}
