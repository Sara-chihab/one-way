import type { Station } from '@/types/models';

interface Props { station: Station; selected?: boolean; onSelect?: (s: Station) => void; label?: string }

export default function StationCard({ station, selected, onSelect, label }: Props) {
  return (
    <button type="button" onClick={() => onSelect?.(station)} aria-pressed={selected}
      className={`w-full rounded-xl border-2 p-4 text-left transition ${selected ? 'border-road bg-road/5' : 'border-line bg-white hover:border-road/50'}`}>
      <p className="font-display text-lg font-bold">{station.name}</p>
      <p className="text-sm text-asphalt/70">{station.address}, {station.city}</p>
      <p className="mt-1 text-xs text-asphalt/60">{station.capacity} places{label ? ` · ${label}` : ''}</p>
    </button>
  );
}
