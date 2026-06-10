<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\BookingStatus;

class PaymentService
{
    public function findByBooking(int $bookingId): ?array
    {
        return (new Payment())->findByBooking($bookingId);
    }

    public function verifyPayment(int $paymentId, int $adminId): bool
    {
        $payment = (new Payment())->find($paymentId);
        if (!$payment || $payment['status'] !== 'pending') {
            return false;
        }

        $paymentModel = new Payment();
        $success = $paymentModel->update($paymentId, [
            'status' => 'verified',
            'verified_by' => $adminId,
            'verified_at' => date('Y-m-d H:i:s'),
        ]);

        return $success;
    }

    public function rejectPayment(int $paymentId, int $adminId, ?string $note = null): bool
    {
        $payment = (new Payment())->find($paymentId);
        if (!$payment || $payment['status'] !== 'pending') {
            return false;
        }

        $paymentModel = new Payment();
        $success = $paymentModel->update($paymentId, [
            'status' => 'rejected',
            'verified_by' => $adminId,
            'verified_at' => date('Y-m-d H:i:s'),
            'notes' => $note,
        ]);

        if ($success) {
            $rejectedStatus = (new BookingStatus())->findByCode('rejected');
            if ($rejectedStatus) {
                (new Booking())->update((int)$payment['booking_id'], ['status_id' => $rejectedStatus['id']]);
            }
        }

        return $success;
    }
}
