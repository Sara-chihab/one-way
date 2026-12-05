import { router } from '@inertiajs/react';
import Card from '@/Components/ui/Card';
import StatusBadge from '@/Components/domain/StatusBadge';
import { CarStatus } from '@/types/enums';

type Car = { id: number; label: string; plate: string; station: string; owner: string; status: CarStatus };
const STATUSES: CarStatus[] = ['validation', 'dispo', 'reservee', 'loue', 'hors_service'];

export default function Fleet({ cars, filters }: { cars: Car[]; filters: { status?: string } }) {
    const filter = (status: string) => router.get(route('admin.fleet'), { status }, { preserveState: true });

    return (
        <div className="mx-auto max-w-6xl space-y-6 p-8">
            <h1 className="text-3xl font-extrabold text-navy-900">Flotte nationale</h1>
            <div className="flex flex-wrap gap-2">
                <button onClick={() => filter('')} className={`rounded-full px-4 py-1.5 text-sm font-bold ${!filters.status ? 'bg-navy-900 text-white' : 'bg-white border border-sand-300'}`}>Toutes</button>
                {STATUSES.map((s) => (
                    <button key={s} onClick={() => filter(s)} className={`rounded-full px-4 py-1.5 text-sm font-bold ${filters.status === s ? 'bg-navy-900 text-white' : 'bg-white border border-sand-300'}`}>
                        {s}
                    </button>
                ))}
            </div>
            <Card>
                <table className="w-full text-sm">
                    <thead className="text-left text-xs uppercase tracking-wider text-slate-500">
                        <tr><th className="py-2">Voiture</th><th>Immatriculation</th><th>Station</th><th>Propriétaire</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        {cars.map((c) => (
                            <tr key={c.id} className="border-t border-sand-200">
                                <td className="py-3 font-semibold text-navy-900">{c.label}</td>
                                <td>{c.plate}</td><td>{c.station}</td><td>{c.owner}</td>
                                <td><StatusBadge status={c.status} /></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </Card>
        </div>
    );
}
