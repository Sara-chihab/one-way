export default function KpiCard({ label, value, hint }: { label: string; value: string | number; hint?: string }) {
    return (
        <div className="rounded-2xl border border-sand-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">{label}</p>
            <p className="mt-1 text-3xl font-extrabold text-navy-900">{value}</p>
            {hint && <p className="mt-1 text-sm font-semibold text-blue-600">{hint}</p>}
        </div>
    );
}
