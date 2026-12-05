import { DAILY_FACTOR, PREPAY_RATE } from './constants';
import type { DurationUnit } from '@/types/enums';

/**
 * AFFICHAGE UNIQUEMENT. Le total réel est recalculé par PricingService (Laravel)
 * à la confirmation. Montants en centimes.
 */
export function previewPrice(pricePerHour: number, duration: number, unit: DurationUnit) {
  const hours = unit === 'hour' ? duration : duration * 24;
  const total = Math.round(unit === 'hour' ? pricePerHour * hours : pricePerHour * hours * DAILY_FACTOR);
  return { total, prepaid: Math.round(total * PREPAY_RATE) };
}
