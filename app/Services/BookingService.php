<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingStatus;
use App\Models\Payment;
use App\Models\TimeSlot;

class BookingService
{
    public function createPendingBooking(int $userId, int $courtId, int $timeSlotId, ?string $bookingDate, string $notes = '', ?string $paymentReference = null, ?float $amount = null): array
    {
        if (!$bookingDate || !strtotime($bookingDate)) {
            return ['success' => false, 'message' => 'Booking date is required.'];
        }
        if ($courtId <= 0 || $timeSlotId <= 0) {
            return ['success' => false, 'message' => 'Court and time slot must be selected.'];
        }

        $timeSlot = (new TimeSlot())->find($timeSlotId);
        if (!$timeSlot || (int)$timeSlot['court_id'] !== $courtId) {
            return ['success' => false, 'message' => 'Time slot invalid for selected court.'];
        }

        $status = (new BookingStatus())->findByCode('pending');
        if (!$status) {
            return ['success' => false, 'message' => 'Booking status configuration missing.'];
        }

        $bookingModel = new Booking();
        $bookingId = $bookingModel->create([
            'user_id' => $userId,
            'court_id' => $courtId,
            'time_slot_id' => $timeSlotId,
            'booking_date' => date('Y-m-d', strtotime($bookingDate)),
            'status_id' => $status['id'],
            'notes' => $notes,
        ]);

        $paymentAmount = $amount ?? (float)$timeSlot['price'];
        $paymentModel = new Payment();
        $paymentId = $paymentModel->create([
            'booking_id' => $bookingId,
            'amount' => $paymentAmount,
            'payment_reference' => $paymentReference,
            'status' => 'pending',
        ]);

        $bookingModel->update($bookingId, ['payment_id' => $paymentId]);

        return ['success' => true, 'booking_id' => $bookingId, 'payment_id' => $paymentId, 'booking' => [
            'user_id' => $userId,
            'court_id' => $courtId,
            'time_slot_id' => $timeSlotId,
            'booking_date' => $bookingDate,
            'status_id' => $status['id'],
            'notes' => $notes,
            'payment_id' => $paymentId,
            'amount' => $paymentAmount,
            'payment_reference' => $paymentReference,
        ]];
    }

    public function getBookingById(int $id): ?array
    {
        return (new Booking())->find($id);
    }

    public function approveBooking(int $bookingId, int $adminId, string $approvedBy): bool
    {
        $statusApproved = (new BookingStatus())->findByCode('approved');
        if (!$statusApproved) {
            return false;
        }

        $bookingModel = new Booking();
        return $bookingModel->update($bookingId, ['status_id' => $statusApproved['id']]);
    }

    public function rejectBooking(int $bookingId, int $adminId, ?string $reason = null): bool
    {
        $statusRejected = (new BookingStatus())->findByCode('rejected');
        if (!$statusRejected) {
            return false;
        }

        return (new Booking())->update($bookingId, ['status_id' => $statusRejected['id'], 'notes' => $reason]);
    }
}
