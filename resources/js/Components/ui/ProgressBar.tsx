export default function ProgressBar({ value }: { value: number }) {
    return (
        <div className="h-2 w-full overflow-hidden rounded-full bg-slate-200">
            <div className="h-full rounded-full bg-gradient-to-r from-blue-600 to-navy-900 transition-all"
                 style={{ width: `${Math.min(100, Math.max(0, value))}%` }} />
        </div>
    );
}
