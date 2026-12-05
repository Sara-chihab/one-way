import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import StatusBadge from '@/Components/domain/StatusBadge';
import { Badge, Button, Card } from '@/Components/ui';
import { formatDate, formatDuration, formatMAD } from '@/lib/format';
import type { BookingStatus } from '@/types/enums';
import type { Booking } from '@/types/models';

const FILTERS: { value: BookingStatus | 'all'; label: string }[] = [
  { value: 'all', label: 'Toutes' }, { value: 'attente', label: 'En attente' },
  { value: 'cours', label: 'En cours' }, { value: 'finie', label: 'Terminées' },
];

export default function Bookings({ bookings, stationId }: { bookings: Booking[]; stationId: number }) {
  const [filter, setFilter] = useState<BookingStatus | 'all'>('all');
  const [busy, setBusy] = useState<number | null>(null);
  const rows = bookings.filter((b) => filter === 'all' || b.status === filter);

  const act = (b: Booking, path: 'identite' | 'cles' | 'retour') => {
    if (path === 'retour' && !confirm(`Clôturer le retour de ${b.carLabel} ?`)) return;
    router.post(`/agent/reservations/${b.id}/${path}`, {}, {
      preserveScroll: true, onStart: () => setBusy(b.id), onFinish: () => setBusy(null),
    });
  };

  return (
    <SpaceLayout title="Réservations de la station" nav={[{ href: '/agent', label: 'Tableau de bord' }, { href: '/agent/reservations', label: 'Réservations' }]}>
      <Head title="Réservations" />
      <div className="flex flex-wrap gap-2">
        {FILTERS.map((f) => (
          <Button key={f.value} variant={filter === f.value ? 'primary' : 'ghost'} aria-pressed={filter === f.value} onClick={() => setFilter(f.value)}>{f.label}</Button>
        ))}
      </div>

      <Card className="overflow-x-auto p-0">
        <table className="w-full text-left text-sm">
          <thead className="bg-mist"><tr>{['Client', 'Voiture', 'Départ', 'Durée', 'Total', 'Statut', 'Actions'].map((h) => <th key={h} className="p-3">{h}</th>)}</tr></thead>
          <tbody>
            {rows.length === 0 && <tr><td colSpan={7} className="p-6 text-center text-asphalt/60">Aucune réservation pour ce filtre.</td></tr>}
            {rows.map((b) => (
              <tr key={b.id} className="border-t border-line">
                <td className="p-3 font-semibold">{b.clientName}</td>
                <td className="p-3">{b.carLabel}</td>
                <td className="p-3">{formatDate(b.startsAt)}<br /><span className="text-asphalt/60">→ {b.dropoffStation}</span></td>
                <td className="p-3">{formatDuration(b.duration, b.unit)}</td>
                <td className="p-3">{formatMAD(b.totalAmount)}</td>
                <td className="space-y-1 p-3"><StatusBadge status={b.status} />{b.identityVerified && <div><Badge tone="ok">Identité validée</Badge></div>}</td>
                <td className="space-x-2 p-3">
                  {!b.identityVerified && b.status === 'attente' && <Button disabled={busy === b.id} onClick={() => act(b, 'identite')}>Valider l'identité</Button>}
                  {b.identityVerified && !b.keysReleased && b.status === 'attente' && <Button disabled={busy === b.id} onClick={() => act(b, 'cles')}>Remettre les clés</Button>}
                  {b.status === 'cours' && <Button variant="ghost" disabled={busy === b.id} onClick={() => act(b, 'retour')}>Clôturer le retour</Button>}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </Card>
      <p className="text-xs text-asphalt/60">Station n° {stationId}</p>
    </SpaceLayout>
  );
}
