import { Head } from '@inertiajs/react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import { Card } from '@/Components/ui';
import { formatMAD } from '@/lib/format';

interface Props {
  kpis: { revenue: number; bookings: number; activeCars: number; occupancyRate: number };
  revenueByDay: { date: string; amount: number }[];
  stations: { id: number; name: string; city: string; bookings: number; revenue: number }[];
}
const NAV = [{ href: '/admin', label: 'Vue nationale' }, { href: '/admin/stations', label: 'Stations' }, { href: '/admin/flotte', label: 'Flotte' }];

export default function Overview({ kpis, revenueByDay, stations }: Props) {
  const max = Math.max(1, ...revenueByDay.map((r) => r.amount));
  const top = Math.max(1, ...stations.map((s) => s.revenue));
  const items = [
    { k: "Chiffre d'affaires", v: formatMAD(kpis.revenue) },
    { k: 'Réservations', v: String(kpis.bookings) },
    { k: 'Voitures en circulation', v: String(kpis.activeCars) },
    { k: "Taux d'occupation", v: `${Math.round(kpis.occupancyRate * 100)} %` },
  ];
  return (
    <SpaceLayout title="Activité nationale" nav={NAV}>
      <Head title="Vue nationale" />
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {items.map((i) => <Card key={i.k}><p className="text-sm text-asphalt/70">{i.k}</p><p className="font-display text-2xl font-bold">{i.v}</p></Card>)}
      </div>

      <Card>
        <h2 className="mb-4 text-lg font-bold">Chiffre d'affaires par jour</h2>
        {revenueByDay.length === 0 ? <p className="text-sm text-asphalt/60">Pas encore de données.</p> : (
          <div className="flex h-48 items-end gap-2" role="img" aria-label="Histogramme du chiffre d'affaires quotidien">
            {revenueByDay.map((r) => (
              <div key={r.date} className="flex h-full flex-1 flex-col items-center justify-end gap-1">
                <div className="w-full rounded-t bg-road" style={{ height: `${(r.amount / max) * 100}%` }} title={formatMAD(r.amount)} />
                <span className="text-[11px] text-asphalt/60">{r.date.slice(5)}</span>
              </div>
            ))}
          </div>
        )}
      </Card>

      <Card>
        <h2 className="mb-4 text-lg font-bold">Performance par station</h2>
        <ul className="space-y-3">
          {stations.map((s) => (
            <li key={s.id}>
              <div className="flex justify-between text-sm"><span className="font-semibold">{s.name} · {s.city}</span><span>{s.bookings} rés. · {formatMAD(s.revenue)}</span></div>
              <div className="mt-1 h-2 rounded bg-mist"><div className="h-2 rounded bg-signal" style={{ width: `${(s.revenue / top) * 100}%` }} /></div>
            </li>
          ))}
        </ul>
      </Card>
    </SpaceLayout>
  );
}
