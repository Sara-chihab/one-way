import { Head, Link } from '@inertiajs/react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import StatusBadge from '@/Components/domain/StatusBadge';
import { Card } from '@/Components/ui';
import { formatDate, formatDuration, formatMAD } from '@/lib/format';
import type { Booking } from '@/types/models';

export default function Confirmation({ booking }: { booking: Booking }) {
  return (
    <SpaceLayout title="Réservation enregistrée" nav={[{ href: '/client/reserver', label: 'Nouvelle réservation' }]}>
      <Head title="Confirmation" />
      <Card className="max-w-2xl space-y-4">
        <div className="flex items-center justify-between">
          <h2 className="text-xl font-bold">Réservation n° {booking.id}</h2>
          <StatusBadge status={booking.status} />
        </div>
        <dl className="grid gap-3 text-sm sm:grid-cols-2">
          <Item k="Voiture" v={booking.carLabel} />
          <Item k="Départ" v={`${booking.pickupStation} — ${formatDate(booking.startsAt)}`} />
          <Item k="Dépose" v={booking.dropoffStation} />
          <Item k="Durée" v={formatDuration(booking.duration, booking.unit)} />
          <Item k="Total" v={formatMAD(booking.totalAmount)} />
          <Item k="Prépaiement" v={formatMAD(booking.prepaidAmount)} />
        </dl>
        <p className="rounded-lg bg-signal/20 p-3 text-sm">
          Présentez-vous à la station avec votre CIN et votre permis originaux. L'agent validera votre identité avant de vous remettre les clés.
        </p>
        <Link href="/client/reserver" className="font-semibold text-road underline">Faire une autre réservation</Link>
      </Card>
    </SpaceLayout>
  );
}
const Item = ({ k, v }: { k: string; v: string }) => <div><dt className="text-asphalt/70">{k}</dt><dd className="font-semibold">{v}</dd></div>;
