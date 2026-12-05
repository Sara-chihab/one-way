import { ButtonHTMLAttributes } from 'react';

type Variant = 'primary' | 'secondary' | 'gold';
const styles: Record<Variant, string> = {
    primary: 'bg-navy-900 text-white hover:bg-navy-800',
    secondary: 'bg-blue-50 text-navy-900 hover:bg-blue-100',
    gold: 'bg-gold-500 text-navy-900 hover:bg-gold-400',
};

export default function Button({ variant = 'primary', className = '', ...props }:
    ButtonHTMLAttributes<HTMLButtonElement> & { variant?: Variant }) {
    return (
        <button
            {...props}
            className={`rounded-xl px-4 py-2 text-sm font-bold transition hover:-translate-y-px disabled:opacity-50 ${styles[variant]} ${className}`}
        />
    );
}
