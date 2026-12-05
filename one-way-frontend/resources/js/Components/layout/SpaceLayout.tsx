// Propriétaire : B (A l'utilise). Version minimale.
import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import type { SharedProps } from '@/types/inertia';

export default function SpaceLayout({ title, nav = [], children }: { title: string; nav?: { href: string; label: string }[]; children: ReactNode }) {
  const { auth, flash } = usePage<SharedProps>().props;
  return (
    <div className="min-h-screen">
      <header className="flex items-center justify-between bg-asphalt px-6 py-3 text-white">
        <Link href="/" className="font-display text-xl font-bold">One-Way</Link>
        <nav className="flex gap-4 text-sm">{nav.map((n) => <Link key={n.href} href={n.href} className="hover:text-signal">{n.label}</Link>)}</nav>
        <span className="text-sm">{auth.user?.name}</span>
      </header>
      <main className="mx-auto max-w-6xl space-y-6 p-6">
        <h1 className="text-3xl font-bold">{title}</h1>
        {flash.success && <p role="status" className="rounded-lg bg-emerald-100 p-3 text-emerald-900">{flash.success}</p>}
        {flash.error && <p role="alert" className="rounded-lg bg-red-100 p-3 text-red-900">{flash.error}</p>}
        {children}
      </main>
    </div>
  );
}
