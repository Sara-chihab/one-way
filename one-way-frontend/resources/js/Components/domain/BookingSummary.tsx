import { Card } from '@/Components/ui';
import { formatDuration, formatMAD } from '@/lib/format';
import { previewPrice } from '@/lib/pricing';
import type { DurationUnit } from '@/types/enums';
import type { Station, WizardCar } from '@/types/models';

interface Props { pickup?: Station; dropoff?: Station; car?: WizardCar; duration: number; unit: DurationUnit }

/** Panneau de droite : simple aperçu. Le total réel est recalculé par le serveur. */
export default function BookingSummary({ pickup, dropoff, car, duration, unit }: Props) {
  const price = car ? previewPrice(car.pricePerHour, duration, unit) : null;
  return (
    <Card className="h-fit space-y-3 lg:sticky lg:top-6">
      <h2 className="text-lg font-bold">Votre réservation</h2>
      <dl className="space-y-2 text-sm">
        <Row k="Départ" v={pickup ? `${pickup.name} (${pickup.city})` : '—'} />
        <Row k="Dépose" v={dropoff ? `${dropoff.name} (${dropoff.city})` : '—'} />
        <Row k="Durée" v={formatDuration(duration, unit)} />
        <Row k="Voiture" v={car?.model ?? '—'} />
      </dl>
      {price && (
        <div className="space-y-1 border-t border-line pt-3">
          <Row k="Total estimé" v={formatMAD(price.total)} strong />
          <Row k="Prépaiement (30 %)" v={formatMAD(price.prepaid)} />
          <p className="text-xs text-asphalt/60">Estimation. Le montant définitif est confirmé à la validation.</p>
        </div>
      )}
    </Card>
  );
}
const Row = ({ k, v, strong }: { k: string; v: string; strong?: boolean }) => (
  <div className="flex justify-between gap-3"><dt className="text-asphalt/70">{k}</dt><dd className={strong ? 'font-bold' : 'font-semibold'}>{v}</dd></div>
);
