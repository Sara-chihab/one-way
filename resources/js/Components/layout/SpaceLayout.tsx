import { ReactNode } from 'react';
import { Link } from '@inertiajs/react';

type Item = { href: string; label: string; count?: number };

export default function SpaceLayout({ title, items, children }: { title: string; items: Item[]; children: ReactNode }) {
    return (
        <div className="flex min-h-screen bg-sand-50">
            <aside className="w-64 bg-gradient-to-b from-navy-950 to-navy-900 p-4 text-slate-300">
                <p className="mb-4 px-3 text-[11px] font-bold uppercase tracking-widest text-gold-300">{title}</p>
                {items.map((i) => (
                    <Link key={i.href} href={i.href}
                          className="mb-1 flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-white/5 hover:text-white">
                        {i.label}
                        {i.count !== undefined && <span className="rounded-full bg-white/10 px-2 text-xs">{i.count}</span>}
                    </Link>
                ))}
            </aside>
            <main className="flex-1 p-8">{children}</main>
        </div>
    );
}
