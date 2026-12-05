import { formatMAD } from '@/lib/format';

type Props = {
    label: string;
    detail: string;
    pricePerHour: number;
    selected: boolean;
    onSelect: () => void;
};

export default function CarCard({ label, detail, pricePerHour, selected, onSelect }: Props) {
    return (
        <button
            type="button"
            onClick={onSelect}
            aria-pressed={selected}
            className={`relative w-full rounded-2xl border bg-white p-5 text-left transition hover:-translate-y-0.5 hover:shadow-lg ${
                selected ? 'border-blue-600 ring-4 ring-blue-100' : 'border-sand-200'
            }`}
        >
            <p className="text-lg font-bold text-navy-900">{label}</p>
            <p className="text-sm text-slate-500">{detail}</p>
            <p className="mt-3 text-xl font-extrabold text-navy-900">
                {formatMAD(pricePerHour)} <span className="text-sm font-semibold text-slate-500">/ heure</span>
            </p>
        </button>
    );
}
