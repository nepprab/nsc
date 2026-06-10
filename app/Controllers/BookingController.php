<?php

namespace App\Controllers;

use App\Services\AuditLogService;
use App\Services\BookingService;
use App\Models\Booking;

class BookingController
{
    public function createBooking(): void
    {
        $userId = (int)$_SESSION[config('auth')['session_user']];
        $courtId = (int)input('court_id');
        $timeSlotId = (int)input('time_slot_id');
        $bookingDate = input('booking_date');
        $notes = input('notes', '');
        $paymentReference = input('payment_reference');
        $amount = input('amount');

        $bookingService = new BookingService();
        $result = $bookingService->createPendingBooking(
            $userId,
            $courtId,
            $timeSlotId,
            $bookingDate,
            $notes,
            $paymentReference,
            $amount !== null ? (float)$amount : null
        );

        if (!$result['success']) {
            abort($result['message'], 422);
        }

        (new AuditLogService())->logUserAction($userId, 'booking_created', 'booking', $result['booking_id'], null, $result['booking']);
        jsonResponse(['message' => 'Booking created and pending payment verification.', 'booking' => $result['booking']]);
    }

    public function history(): void
    {
        $userId = (int)$_SESSION[config('auth')['session_user']];
        $bookings = (new Booking())->findByUser($userId);
        jsonResponse(['bookings' => $bookings]);
    }
}
