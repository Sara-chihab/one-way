import { ReactNode } from 'react';

export default function Card({ title, children }: { title?: string; children: ReactNode }) {
    return (
        <section className="rounded-2xl border border-sand-200 bg-white p-6 shadow-sm">
            {title && <h2 className="mb-5 border-b border-sand-200 pb-3 text-lg font-bold text-navy-900">{title}</h2>}
            {children}
        </section>
    );
}
