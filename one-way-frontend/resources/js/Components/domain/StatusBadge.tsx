// Propriétaire : B
import { Badge } from '@/Components/ui';
import type { BookingStatus } from '@/types/enums';

const MAP: Record<BookingStatus, { label: string; tone: 'neutral' | 'ok' | 'warn' | 'bad' }> = {
  attente: { label: 'En attente', tone: 'warn' },
  cours: { label: 'En cours', tone: 'ok' },
  finie: { label: 'Terminée', tone: 'neutral' },
  annulee: { label: 'Annulée', tone: 'bad' },
};
export default function StatusBadge({ status }: { status: BookingStatus }) {
  return <Badge tone={MAP[status].tone}>{MAP[status].label}</Badge>;
}
