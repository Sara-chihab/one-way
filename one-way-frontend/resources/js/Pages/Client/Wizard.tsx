import { Head, router, usePage } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import SpaceLayout from '@/Components/layout/SpaceLayout';
import BookingSummary from '@/Components/domain/BookingSummary';
import StationCard from '@/Components/domain/StationCard';
import StepBar from '@/Components/domain/StepBar';
import { Button, Card, Field, Input, Select } from '@/Components/ui';
import { CITIES, DURATION_UNITS, WIZARD_STEPS } from '@/lib/constants';
import { formatMAD } from '@/lib/format';
import { previewPrice } from '@/lib/pricing';
import { validateStep, type Errors } from '@/lib/validators';
import { useBookingWizard } from '@/hooks/useBookingWizard';
import type { Station, WizardCar } from '@/types/models';
import type { RentalMode } from '@/types/enums';
import type { SharedProps } from '@/types/inertia';

interface Props { stations: Station[]; cars: WizardCar[]; pricing: { hourly: boolean; rentalMode: RentalMode } }

export default function Wizard({ stations, cars }: Props) {
  const serverErrors = usePage<SharedProps>().props.errors ?? {};
  const w = useBookingWizard(WIZARD_STEPS.length);
  const { data: d, step } = w;
  const [errors, setErrors] = useState<Errors>({});
  const [sending, setSending] = useState(false);

  const cityStations = useMemo(() => stations.filter((s) => s.city === d.city), [stations, d.city]);
  const availableCars = useMemo(() => cars.filter((c) => c.available && c.stationId === d.pickupStationId), [cars, d.pickupStationId]);
  const pickup = stations.find((s) => s.id === d.pickupStationId);
  const dropoff = stations.find((s) => s.id === d.dropoffStationId);
  const car = cars.find((c) => c.id === d.carId);
  const errs: Errors = { ...serverErrors, ...errors };

  const goNext = () => {
    const e = validateStep(step, d);
    setErrors(e);
    if (Object.keys(e).length === 0) w.next();
  };

  const submit = () => {
    setSending(true);
    router.post('/client/reservations', {
      first_name: d.firstName, last_name: d.lastName, phone: d.phone,
      cin: d.cin, license: d.license,
      pickup_station_id: d.pickupStationId, dropoff_station_id: d.dropoffStationId,
      car_id: d.carId, duration: d.duration, unit: d.unit, starts_at: d.startsAt || null,
    }, {
      forceFormData: true,
      onSuccess: () => w.reset(),
      onFinish: () => setSending(false),
    });
  };

  const maxDuration = DURATION_UNITS.find((u) => u.value === d.unit)!.max;

  return (
    <SpaceLayout title="Réserver une voiture" nav={[{ href: '/client/reserver', label: 'Réserver' }]}>
      <Head title="Réserver" />
      <StepBar steps={WIZARD_STEPS} current={step} />

      <div className="grid gap-6 lg:grid-cols-[1fr_320px]">
        <Card className="space-y-5">
          {step === 0 && (
            <>
              <h2 className="text-xl font-bold">Vos informations</h2>
              <div className="grid gap-4 sm:grid-cols-2">
                <Field label="Nom" error={errs.lastName ?? errs.last_name}><Input value={d.lastName} onChange={(e) => w.set('lastName', e.target.value)} autoComplete="family-name" /></Field>
                <Field label="Prénom" error={errs.firstName ?? errs.first_name}><Input value={d.firstName} onChange={(e) => w.set('firstName', e.target.value)} autoComplete="given-name" /></Field>
              </div>
              <Field label="Téléphone" error={errs.phone}><Input type="tel" inputMode="tel" placeholder="0612345678" value={d.phone} onChange={(e) => w.set('phone', e.target.value)} /></Field>
            </>
          )}

          {step === 1 && (
            <>
              <h2 className="text-xl font-bold">Vos documents</h2>
              <p className="text-sm text-asphalt/70">Scans en JPG, PNG ou PDF, 5 Mo maximum. Ils sont stockés de façon privée.</p>
              <Field label="Carte d'identité (CIN)" error={errs.cin}>
                <Input type="file" accept="image/jpeg,image/png,application/pdf" onChange={(e) => w.set('cin', e.target.files?.[0] ?? null)} />
              </Field>
              <Field label="Permis de conduire" error={errs.license}>
                <Input type="file" accept="image/jpeg,image/png,application/pdf" onChange={(e) => w.set('license', e.target.files?.[0] ?? null)} />
              </Field>
              {(d.cin || d.license) && <p className="text-sm text-road">Ajouté : {[d.cin?.name, d.license?.name].filter(Boolean).join(', ')}</p>}
            </>
          )}

          {step === 2 && (
            <>
              <h2 className="text-xl font-bold">Votre trajet</h2>
              <div className="grid gap-4 sm:grid-cols-3">
                <Field label="Ville de départ" error={errs.city}>
                  <Select value={d.city} onChange={(e) => { w.set('city', e.target.value); w.set('pickupStationId', null); w.set('carId', null); }}>
                    <option value="">Choisir…</option>
                    {CITIES.map((c) => <option key={c}>{c}</option>)}
                  </Select>
                </Field>
                <Field label="Durée" error={errs.duration}>
                  <Input type="number" min={1} max={maxDuration} value={d.duration} onChange={(e) => w.set('duration', Number(e.target.value))} />
                </Field>
                <Field label="Unité">
                  <Select value={d.unit} onChange={(e) => w.set('unit', e.target.value as 'hour' | 'day')}>
                    {DURATION_UNITS.map((u) => <option key={u.value} value={u.value}>{u.label}</option>)}
                  </Select>
                </Field>
              </div>

              {d.city && (
                <section className="space-y-2">
                  <h3 className="font-bold">Station de départ à {d.city}</h3>
                  {errs.pickupStationId && <p role="alert" className="text-sm text-danger">{errs.pickupStationId}</p>}
                  <div className="grid gap-3 sm:grid-cols-2">
                    {cityStations.length === 0 && <p className="text-sm">Aucune station disponible dans cette ville.</p>}
                    {cityStations.map((s) => <StationCard key={s.id} station={s} selected={d.pickupStationId === s.id}
                      onSelect={() => { w.set('pickupStationId', s.id); w.set('carId', null); }} />)}
                  </div>
                </section>
              )}

              <section className="space-y-2">
                <h3 className="font-bold">Station de dépose (même ville ou autre ville)</h3>
                {errs.dropoffStationId && <p role="alert" className="text-sm text-danger">{errs.dropoffStationId}</p>}
                <div className="grid gap-3 sm:grid-cols-2">
                  {stations.map((s) => <StationCard key={s.id} station={s} selected={d.dropoffStationId === s.id} onSelect={() => w.set('dropoffStationId', s.id)} />)}
                </div>
              </section>
            </>
          )}

          {step === 3 && (
            <>
              <h2 className="text-xl font-bold">Choisissez votre voiture</h2>
              {errs.carId && <p role="alert" className="text-sm text-danger">{errs.carId}</p>}
              {availableCars.length === 0 && <p>Aucune voiture disponible dans cette station. Changez de station à l'étape précédente.</p>}
              <div className="grid gap-3 sm:grid-cols-2">
                {availableCars.map((c) => {
                  const p = previewPrice(c.pricePerHour, d.duration, d.unit);
                  return (
                    <button key={c.id} type="button" aria-pressed={d.carId === c.id} onClick={() => w.set('carId', c.id)}
                      className={`rounded-xl border-2 p-4 text-left ${d.carId === c.id ? 'border-road bg-road/5' : 'border-line hover:border-road/50'}`}>
                      <p className="font-display text-lg font-bold">{c.model}</p>
                      <p className="text-sm">{formatMAD(c.pricePerHour)} / heure</p>
                      <p className="text-sm font-semibold text-road">≈ {formatMAD(p.total)} au total</p>
                    </button>
                  );
                })}
              </div>
            </>
          )}

          {step === 4 && (
            <>
              <h2 className="text-xl font-bold">Vérifiez et confirmez</h2>
              <p>{d.firstName} {d.lastName} · {d.phone}</p>
              <p className="text-sm text-asphalt/70">Votre identité sera validée par l'agent à la station avant la remise des clés. Le paiement se fait sur place.</p>
              {Object.keys(serverErrors).length > 0 && (
                <ul role="alert" className="list-disc pl-5 text-sm text-danger">{Object.values(serverErrors).map((m) => <li key={m}>{m}</li>)}</ul>
              )}
            </>
          )}

          <div className="flex justify-between border-t border-line pt-4">
            <Button variant="ghost" onClick={w.back} disabled={step === 0}>Retour</Button>
            {step < WIZARD_STEPS.length - 1
              ? <Button onClick={goNext}>Continuer</Button>
              : <Button onClick={submit} disabled={sending}>{sending ? 'Envoi…' : 'Confirmer la réservation'}</Button>}
          </div>
        </Card>

        <BookingSummary pickup={pickup} dropoff={dropoff} car={car} duration={d.duration} unit={d.unit} />
      </div>
    </SpaceLayout>
  );
}
