import { PayoutStatus } from '@/types/enums';

const steps = ['Déposée', 'Récupérée', 'Payée'];

export default function PayoutStepper({ status }: { status: PayoutStatus }) {
    const current = status === 'due' ? 0 : status === 'recuperee' ? 1 : 2;
    return (
        <div className="flex flex-wrap gap-1.5">
            {steps.map((s, i) => (
                <span key={s} className={`rounded-md px-2 py-0.5 text-[11px] ${i <= current ? 'bg-emerald-100 font-bold text-emerald-800' : 'bg-slate-100 text-slate-500'}`}>
                    {s}
                </span>
            ))}
        </div>
    );
}
