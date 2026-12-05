import type { User } from './models';

export interface SharedProps {
  auth: { user: User | null };
  flash: { success?: string; error?: string };
  errors: Record<string, string>;
  [key: string]: unknown;
}
