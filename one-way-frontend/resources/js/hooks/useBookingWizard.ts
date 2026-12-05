import { useCallback, useEffect, useState } from 'react';
import type { DurationUnit } from '@/types/enums';

export interface WizardData {
  firstName: string; lastName: string; phone: string;
  cin: File | null; license: File | null;
  city: string; pickupStationId: number | null; dropoffStationId: number | null;
  duration: number; unit: DurationUnit; startsAt: string;
  carId: number | null;
}

const KEY = 'oneway.wizard';
const empty: WizardData = {
  firstName: '', lastName: '', phone: '', cin: null, license: null,
  city: '', pickupStationId: null, dropoffStationId: null,
  duration: 4, unit: 'hour', startsAt: '', carId: null,
};

/** Les fichiers ne sont jamais persistés ; le reste survit au rechargement. */
function load(): { step: number; data: WizardData } {
  try {
    const raw = sessionStorage.getItem(KEY);
    if (raw) { const p = JSON.parse(raw); return { step: p.step ?? 0, data: { ...empty, ...p.data, cin: null, license: null } }; }
  } catch { /* stockage indisponible */ }
  return { step: 0, data: empty };
}

export function useBookingWizard(total: number) {
  const [state, setState] = useState(load);

  useEffect(() => {
    try {
      const { cin, license, ...rest } = state.data;
      sessionStorage.setItem(KEY, JSON.stringify({ step: state.step, data: rest }));
    } catch { /* ignore */ }
  }, [state]);

  const set = useCallback(<K extends keyof WizardData>(k: K, v: WizardData[K]) =>
    setState((s) => ({ ...s, data: { ...s.data, [k]: v } })), []);
  const next = () => setState((s) => ({ ...s, step: Math.min(s.step + 1, total - 1) }));
  const back = () => setState((s) => ({ ...s, step: Math.max(s.step - 1, 0) }));
  const reset = () => { try { sessionStorage.removeItem(KEY); } catch { /* ignore */ } setState({ step: 0, data: empty }); };

  return { step: state.step, data: state.data, set, next, back, reset };
}
