import { useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import Card from '@/Components/ui/Card';
import Button from '@/Components/ui/Button';

type Station = { id: number; name: string; city: string };

export default function Publish({ stations }: { stations: Station[] }) {
    const form = useForm({
        station_id: stations[0]?.id ?? '',
        brand: '', model: '', plate: '', year: new Date().getFullYear(),
        price_per_hour: 2500, rental_mode: 'ville',
    });

    const submit = (e: FormEvent) => { e.preventDefault(); form.post(route('loueur.cars.store')); };

    const field = (key: keyof typeof form.data, label: string, type = 'text') => (
        <div>
            <label className="mb-1.5 block text-sm font-semibold text-slate-700">{label}</label>
            <input name={String(key)} type={type} value={String(form.data[key])} onChange={(e) => form.setData(key, e.target.value as never)}
                   className="h-12 w-full rounded-xl border border-sand-300 bg-cream-50 px-4 focus:border-blue-600 focus:outline-none" />
            {form.errors[key] && <p className="mt-1 text-sm text-red-600">{form.errors[key]}</p>}
        </div>
    );

    return (
        <form onSubmit={submit} className="mx-auto max-w-3xl space-y-6">
            <h1 className="text-3xl font-extrabold text-navy-900">Publier ma voiture</h1>
            <Card title="Véhicule">
                <div className="grid grid-cols-2 gap-4">
                    {field('brand', 'Marque')}{field('model', 'Modèle')}
                    {field('plate', 'Immatriculation')}{field('year', 'Année', 'number')}
                </div>
            </Card>
            <Card title="Station et mode de location">
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="mb-1.5 block text-sm font-semibold text-slate-700">Station</label>
                        <select value={form.data.station_id} onChange={(e) => form.setData('station_id', Number(e.target.value))}
                                className="h-12 w-full rounded-xl border border-sand-300 bg-cream-50 px-4">
                            {stations.map((s) => <option key={s.id} value={s.id}>{s.name} · {s.city}</option>)}
                        </select>
                    </div>
                    {field('price_per_hour', 'Tarif par heure (centimes)', 'number')}
                </div>
                <div className="mt-5 grid grid-cols-2 gap-4">
                    {[
                        ['ville', 'Ma ville uniquement', 'Payé à l’heure, la voiture circule dans votre ville.'],
                        ['national', 'Réseau national', 'Tarif plus élevé, vous récupérez la voiture à l’arrivée.'],
                    ].map(([v, t, d]) => (
                        <label key={v} className={`cursor-pointer rounded-2xl border p-4 ${form.data.rental_mode === v ? 'border-blue-600 ring-4 ring-blue-100' : 'border-sand-200'}`}>
                            <input type="radio" className="sr-only" checked={form.data.rental_mode === v} onChange={() => form.setData('rental_mode', v)} />
                            <p className="font-bold text-navy-900">{t}</p>
                            <p className="text-sm text-slate-500">{d}</p>
                        </label>
                    ))}
                </div>
            </Card>
            <div className="flex justify-end">
                <Button variant="gold" type="submit" disabled={form.processing}>Envoyer à l’agent</Button>
            </div>
        </form>
    );
}
