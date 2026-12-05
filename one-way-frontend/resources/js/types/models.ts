import type { BookingStatus, CarStatus, DurationUnit, RentalMode, Role } from './enums';

/** Tous les montants sont en CENTIMES (entiers). */
export interface User { id: number; name: string; email: string; phone?: string; role: Role }

export interface Station {
  id: number; name: string; city: string; address: string;
  latitude: number; longitude: number; capacity: number;
}

export interface Car {
  id: number; brand: string; model: string; plate: string; year: number;
  pricePerHour: number; rentalMode: RentalMode; status: CarStatus; stationId: number;
}

/** Voiture telle qu'envoyée au Wizard (contrat Client/Wizard) */
export interface WizardCar { id: number; model: string; pricePerHour: number; stationId: number; available: boolean }

export interface Booking {
  id: number; clientName: string; carLabel: string;
  pickupStation: string; dropoffStation: string;
  startsAt: string; duration: number; unit: DurationUnit;
  totalAmount: number; prepaidAmount: number;
  status: BookingStatus; identityVerified: boolean; keysReleased: boolean;
}
