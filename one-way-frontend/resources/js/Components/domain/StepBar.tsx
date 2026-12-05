export default function StepBar({ steps, current }: { steps: readonly string[]; current: number }) {
  return (
    <ol className="flex flex-wrap gap-2" aria-label="Étapes de réservation">
      {steps.map((s, i) => {
        const state = i < current ? 'done' : i === current ? 'current' : 'todo';
        const cls = { done: 'bg-road text-white', current: 'bg-signal text-asphalt', todo: 'bg-white text-asphalt/60 border border-line' }[state];
        return (
          <li key={s} aria-current={state === 'current' ? 'step' : undefined}
              className={`flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-semibold ${cls}`}>
            <span className="grid h-5 w-5 place-items-center rounded-full bg-black/10 text-xs">{state === 'done' ? '✓' : i + 1}</span>
            {s}
          </li>
        );
      })}
    </ol>
  );
}
