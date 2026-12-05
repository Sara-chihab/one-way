import { Head, router, useForm } from '@inertiajs/react';
import { useState, type FormEvent } from 'react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import { Button, Card, Field, Input, Select } from '@/Components/ui';
import { CITIES } from '@/lib/constants';
import type { Station } from '@/types/models';

const NAV = [{ href: '/admin', label: 'Vue nationale' }, { href: '/admin/stations', label: 'Stations' }, { href: '/admin/flotte', label: 'Flotte' }];
const blank = { name: '', city: '', address: '', latitude: '', longitude: '', capacity: '' };

export default function Stations({ stations }: { stations: Station[] }) {
  const [editing, setEditing] = useState<Station | null>(null);
  const form = useForm(blank);

  const edit = (s: Station) => {
    setEditing(s);
    form.setData({ name: s.name, city: s.city, address: s.address, latitude: String(s.latitude), longitude: String(s.longitude), capacity: String(s.capacity) });
    form.clearErrors();
  };
  const reset = () => { setEditing(null); form.reset(); form.clearErrors(); };

  const submit = (e: FormEvent) => {
    e.preventDefault();
    const opts = { preserveScroll: true, onSuccess: reset };
    if (editing) form.put(`/admin/stations/${editing.id}`, opts);
    else form.post('/admin/stations', opts);
  };
  const remove = (s: Station) => { if (confirm(`Supprimer la station ${s.name} ?`)) router.delete(`/admin/stations/${s.id}`, { preserveScroll: true }); };

  return (
    <SpaceLayout title="Stations" nav={NAV}>
      <Head title="Stations" />
      <div className="grid gap-6 lg:grid-cols-[1fr_360px]">
        <Card className="overflow-x-auto p-0">
          <table className="w-full text-left text-sm">
            <thead className="bg-mist"><tr>{['Station', 'Ville', 'Capacité', ''].map((h) => <th key={h} className="p-3">{h}</th>)}</tr></thead>
            <tbody>
              {stations.length === 0 && <tr><td colSpan={4} className="p-6 text-center text-asphalt/60">Aucune station. Ajoutez la première avec le formulaire.</td></tr>}
              {stations.map((s) => (
                <tr key={s.id} className="border-t border-line">
                  <td className="p-3 font-semibold">{s.name}<br /><span className="font-normal text-asphalt/60">{s.address}</span></td>
                  <td className="p-3">{s.city}</td>
                  <td className="p-3">{s.capacity}</td>
                  <td className="space-x-2 p-3 text-right">
                    <Button variant="ghost" onClick={() => edit(s)}>Modifier</Button>
                    <Button variant="danger" onClick={() => remove(s)}>Supprimer</Button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </Card>

        <Card>
          <form onSubmit={submit} className="space-y-3">
            <h2 className="text-lg font-bold">{editing ? `Modifier ${editing.name}` : 'Nouvelle station'}</h2>
            <Field label="Nom" error={form.errors.name}><Input value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} /></Field>
            <Field label="Ville" error={form.errors.city}>
              <Select value={form.data.city} onChange={(e) => form.setData('city', e.target.value)}>
                <option value="">Choisir…</option>{CITIES.map((c) => <option key={c}>{c}</option>)}
              </Select>
            </Field>
            <Field label="Adresse" error={form.errors.address}><Input value={form.data.address} onChange={(e) => form.setData('address', e.target.value)} /></Field>
            <div className="grid grid-cols-2 gap-3">
              <Field label="Latitude" error={form.errors.latitude}><Input inputMode="decimal" value={form.data.latitude} onChange={(e) => form.setData('latitude', e.target.value)} /></Field>
              <Field label="Longitude" error={form.errors.longitude}><Input inputMode="decimal" value={form.data.longitude} onChange={(e) => form.setData('longitude', e.target.value)} /></Field>
            </div>
            <Field label="Capacité (places)" error={form.errors.capacity}><Input type="number" min={1} value={form.data.capacity} onChange={(e) => form.setData('capacity', e.target.value)} /></Field>
            <div className="flex gap-2">
              <Button type="submit" disabled={form.processing}>{editing ? 'Enregistrer' : 'Ajouter la station'}</Button>
              {editing && <Button variant="ghost" onClick={reset}>Annuler</Button>}
            </div>
          </form>
        </Card>
      </div>
    </SpaceLayout>
  );
}
