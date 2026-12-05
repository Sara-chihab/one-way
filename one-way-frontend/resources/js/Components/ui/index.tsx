// Propriétaire : B (design system). Versions minimales fournies pour l'intégration.
import type { ButtonHTMLAttributes, InputHTMLAttributes, ReactNode, SelectHTMLAttributes } from 'react';

export function Button({ variant = 'primary', className = '', ...p }: ButtonHTMLAttributes<HTMLButtonElement> & { variant?: 'primary' | 'ghost' | 'danger' }) {
  const v = {
    primary: 'bg-road text-white hover:bg-road-dark',
    ghost: 'border border-line bg-white text-asphalt hover:bg-mist',
    danger: 'bg-danger text-white hover:opacity-90',
  }[variant];
  return <button type="button" {...p} className={`rounded-lg px-4 py-2 font-semibold transition disabled:opacity-50 ${v} ${className}`} />;
}

const field = 'w-full rounded-lg border border-line bg-white px-3 py-2';
export function Field({ label, error, children }: { label: string; error?: string; children: ReactNode }) {
  return (
    <label className="block space-y-1">
      <span className="text-sm font-semibold">{label}</span>
      {children}
      {error && <span role="alert" className="block text-sm text-danger">{error}</span>}
    </label>
  );
}
export const Input = (p: InputHTMLAttributes<HTMLInputElement>) => <input {...p} className={`${field} ${p.className ?? ''}`} />;
export const Select = (p: SelectHTMLAttributes<HTMLSelectElement>) => <select {...p} className={`${field} ${p.className ?? ''}`} />;
export const Card = ({ children, className = '' }: { children: ReactNode; className?: string }) =>
  <div className={`rounded-xl border border-line bg-white p-5 ${className}`}>{children}</div>;
export const Badge = ({ children, tone = 'neutral' }: { children: ReactNode; tone?: 'neutral' | 'ok' | 'warn' | 'bad' }) => {
  const t = { neutral: 'bg-mist text-asphalt', ok: 'bg-emerald-100 text-emerald-900', warn: 'bg-amber-100 text-amber-900', bad: 'bg-red-100 text-red-900' }[tone];
  return <span className={`inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold ${t}`}>{children}</span>;
};
