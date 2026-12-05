import { router } from '@inertiajs/react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import KpiCard from '@/Components/domain/KpiCard';
import Card from '@/Components/ui/Card';
import ProgressBar from '@/Components/ui/ProgressBar';
import StatusBadge from '@/Components/domain/StatusBadge';
import { formatMAD } from '@/lib/format';
import { usePolling } from '@/hooks/usePolling';

type Props = {
    stats: { present: number; capacity: number; returnsExpected: number; payoutsDue: number };
    pendingCars: { id: number; brand: string; model: string; plate: string }[];
};

const ITEMS = [
    { href: '/agent', label: 'Tableau de bord' },
    { href: '/agent/paiements', label: 'Paiements loueurs' },
];

export default function Dashboard({ stats, pendingCars }: Props) {
    usePolling(['stats', 'pendingCars']);
    const fill = stats.capacity ? Math.round((stats.present / stats.capacity) * 100) : 0;

    return (
        <SpaceLayout title="Agent de station" items={ITEMS}>
            <div className="mb-8 flex items-center justify-between">
                <h1 className="text-3xl font-extrabold text-navy-900">Tableau de bord</h1>
                <span className="rounded-full border border-sand-300 bg-white px-4 py-1.5 text-sm font-semibold text-emerald-700">● Temps réel</span>
            </div>
            <div className="mb-8 grid grid-cols-4 gap-5">
                <KpiCard label="Voitures présentes" value={`${stats.present} / ${stats.capacity}`} hint={`${fill} % de remplissage`} />
                <KpiCard label="Retours attendus" value={stats.returnsExpected} />
                <KpiCard label="Loueurs à payer" value={formatMAD(stats.payoutsDue)} />
                <KpiCard label="Voitures à valider" value={pendingCars.length} />
            </div>
            <div className="mb-8"><ProgressBar value={fill} /></div>
            <Card title="Voitures de loueurs à valider">
                {pendingCars.length === 0 && <p className="text-sm text-slate-500">Aucune voiture en attente.</p>}
                {pendingCars.map((c) => (
                    <div key={c.id} className="flex items-center justify-between border-b border-sand-200 py-3 last:border-0">
                        <span className="font-semibold text-navy-900">{c.brand} {c.model} · {c.plate}</span>
                        <div className="flex items-center gap-3">
                            <StatusBadge status="validation" />
                            <button className="rounded-lg bg-navy-900 px-3 py-1.5 text-sm font-bold text-white"
                                    onClick={() => router.post(route('agent.cars.validate', c.id))}>
                                Valider les documents
                            </button>
                        </div>
                    </div>
                ))}
            </Card>
        </SpaceLayout>
    );
}
