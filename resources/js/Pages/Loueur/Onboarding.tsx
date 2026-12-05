import { useForm } from '@inertiajs/react';
import Card from '@/Components/ui/Card';
import DocumentUpload from '@/Components/domain/DocumentUpload';
import StatusBadge from '@/Components/domain/StatusBadge';
import Button from '@/Components/ui/Button';

type Doc = { id: number; type: string; verified_at: string | null };

const DOCS = [
    { type: 'cin', label: 'Carte d’identité (CIN)' },
    { type: 'carte_grise', label: 'Carte grise', hint: 'Preuve de propriété' },
    { type: 'assurance', label: 'Attestation d’assurance', hint: 'En cours de validité' },
];

export default function Onboarding({ documents }: { documents: Doc[] }) {
    const form = useForm<{ type: string; document: File | null }>({ type: '', document: null });

    const send = (type: string) => (file: File | null) => {
        form.setData({ type, document: file });
        if (file) form.post(route('loueur.documents.store'), { forceFormData: true, preserveScroll: true });
    };

    return (
        <div className="mx-auto max-w-3xl space-y-6">
            <h1 className="text-3xl font-extrabold text-navy-900">Mes documents</h1>
            <Card title="Documents à fournir">
                <div className="space-y-4">
                    {DOCS.map((d) => {
                        const sent = documents.find((x) => x.type === d.type);
                        return (
                            <div key={d.type} className="space-y-2">
                                <DocumentUpload name="document" label={d.label} hint={d.hint}
                                                error={form.errors.document} onChange={send(d.type)} />
                                {sent && <StatusBadge status={sent.verified_at ? 'dispo' : 'validation'} />}
                            </div>
                        );
                    })}
                </div>
            </Card>
            <Card title="Règlement One-Way">
                <p className="mb-4 text-sm text-slate-600">Un agent de station vérifie vos documents avant la mise en ligne de votre voiture.</p>
                <Button variant="gold" onClick={() => window.location.assign(route('loueur.cars.create'))}>
                    Ajouter une voiture
                </Button>
            </Card>
        </div>
    );
}
