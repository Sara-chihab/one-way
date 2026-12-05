import { useEffect } from 'react';
import { router } from '@inertiajs/react';

/** Recharge les props indiquées toutes les `interval` ms (remplacé par Reverb si disponible). */
export function usePolling(only: string[], interval = 5000) {
    useEffect(() => {
        const id = setInterval(() => router.reload({ only, preserveScroll: true }), interval);
        return () => clearInterval(id);
    }, [only.join(','), interval]);
}
