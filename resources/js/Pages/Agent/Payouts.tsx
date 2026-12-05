import { router } from '@inertiajs/react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import Card from '@/Components/ui/Card';
import Button from '@/Components/ui/Button';
import PayoutStepper from '@/Components/domain/PayoutStepper';
import StatusBadge from '@/Components/domain/StatusBadge';
import { formatMAD } from '@/lib/format';
import { PayoutStatus } from '@/types/enums';

type Payout = { id: number; ownerName: string; carLabel: string; amount: number; status: PayoutStatus };

const ITEMS = [
    { href: '/agent', label: 'Tableau de bord' },
    { href: '/agent/paiements', label: 'Paiements loueurs' },
];

export default function Payouts({ payouts }: { payouts: Payout[] }) {
    return (
        <SpaceLayout title="Agent de station" items={ITEMS}>
            <h1 className="mb-6 text-3xl font-extrabold text-navy-900">Paiements aux loueurs</h1>
            <Card>
                <p className="mb-4 text-sm text-slate-500">Le loueur est payé à la récupération de sa voiture, après vérification.</p>
                <table className="w-full text-sm">
                    <thead className="text-left text-xs uppercase tracking-wider text-slate-500">
                        <tr><th className="py-2">Loueur</th><th>Voiture</th><th>Étapes</th><th>Montant</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        {payouts.map((p) => (
                            <tr key={p.id} className="border-t border-sand-200">
                                <td className="py-3 font-semibold text-navy-900">{p.ownerName}</td>
                                <td>{p.carLabel}</td>
                                <td><PayoutStepper status={p.status} /></td>
                                <td className="font-bold">{formatMAD(p.amount)}</td>
                                <td>
                                    {p.status === 'due' && <Button variant="secondary" onClick={() => router.post(route('agent.payouts.recover', p.id))}>Confirmer récupération</Button>}
                                    {p.status === 'recuperee' && <Button onClick={() => router.post(route('agent.payouts.pay', p.id))}>Valider paiement</Button>}
                                    {p.status === 'payee' && <StatusBadge status="payee" />}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </Card>
        </SpaceLayout>
    );
}
