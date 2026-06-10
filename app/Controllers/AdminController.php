<?php

namespace App\Controllers;

use App\Services\AdminService;
use App\Services\AuditLogService;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Models\Admin;
use App\Models\Payment;

class AdminController
{
    public function showLogin(): void
    {
        view('admin/login', [
            'pageTitle' => 'Admin login - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    public function login(): void
    {
        $email = filter_var(input('email'), FILTER_VALIDATE_EMAIL);
        $password = input('password');

        if (!$email || !$password) {
            abort('Valid email and password are required.', 422);
        }

        $adminModel = new Admin();
        $admin = $adminModel->findByEmail($email);
        if (!$admin || !password_verify($password, $admin['password'])) {
            abort('Invalid admin credentials.', 401);
        }

        $_SESSION[config('auth')['session_admin']] = $admin['id'];
        jsonResponse([
            'message' => 'Admin logged in successfully.',
            'csrf_token' => csrf_token(),
            'redirect' => '/admin/dashboard'
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION[config('auth')['session_admin']]);
        jsonResponse(['message' => 'Admin logged out.']);
    }

    public function dashboard(): void
    {
        view('admin/dashboard', [
            'pageTitle' => 'Admin dashboard - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    public function listBookings(): void
    {
        $stmt = db()->query(
            'SELECT b.*, u.name AS customer_name, u.email AS customer_email, s.code AS status_code, s.label AS status_label, p.id AS payment_id, p.status AS payment_status, p.payment_reference, p.amount FROM bookings b JOIN users u ON b.user_id = u.id JOIN booking_statuses s ON b.status_id = s.id LEFT JOIN payments p ON b.payment_id = p.id ORDER BY b.created_at DESC'
        );
        jsonResponse(['bookings' => $stmt->fetchAll()]);
    }

    public function approveBooking(int $id): void
    {
        $booking = (new BookingService())->getBookingById($id);
        if (!$booking) {
            abort('Booking not found.', 404);
        }

        $payment = (new PaymentService())->findByBooking($booking['id']);
        if (!$payment || $payment['status'] !== 'verified') {
            abort('Payment must be verified before approval.', 422);
        }

        $status = (new BookingService())->approveBooking($id, (int)$_SESSION[config('auth')['session_admin']], 'admin');
        if (!$status) {
            abort('Unable to approve booking.', 500);
        }

        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'booking_approved', 'booking', $id, $booking, ['status' => 'approved']);
        jsonResponse(['message' => 'Booking approved.']);
    }

    public function rejectBooking(int $id): void
    {
        $booking = (new BookingService())->getBookingById($id);
        if (!$booking) {
            abort('Booking not found.', 404);
        }

        $reason = input('reason', 'Rejected by admin');
        $success = (new BookingService())->rejectBooking($id, (int)$_SESSION[config('auth')['session_admin']], $reason);
        if (!$success) {
            abort('Unable to reject booking.', 500);
        }

        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'booking_rejected', 'booking', $id, $booking, ['status' => 'rejected', 'reason' => $reason]);
        jsonResponse(['message' => 'Booking rejected.']);
    }

    public function listPayments(): void
    {
        $stmt = db()->query('SELECT p.*, b.booking_date, u.name AS customer_name, u.email AS customer_email FROM payments p JOIN bookings b ON p.booking_id = b.id JOIN users u ON b.user_id = u.id ORDER BY p.created_at DESC');
        jsonResponse(['payments' => $stmt->fetchAll()]);
    }

    public function verifyPayment(int $id): void
    {
        $paymentModel = new PaymentService();
        $payment = (new Payment())->find($id);
        if (!$payment) {
            abort('Payment not found.', 404);
        }

        $success = $paymentModel->verifyPayment($id, (int)$_SESSION[config('auth')['session_admin']]);
        if (!$success) {
            abort('Unable to verify payment.', 500);
        }

        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'payment_verified', 'payment', $id, $payment, ['status' => 'verified']);
        jsonResponse(['message' => 'Payment verified.']);
    }

    public function rejectPayment(int $id): void
    {
        $paymentModel = new PaymentService();
        $payment = (new Payment())->find($id);
        if (!$payment) {
            abort('Payment not found.', 404);
        }

        $note = input('note');
        $success = $paymentModel->rejectPayment($id, (int)$_SESSION[config('auth')['session_admin']], $note);
        if (!$success) {
            abort('Unable to reject payment.', 500);
        }

        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'payment_rejected', 'payment', $id, $payment, ['status' => 'rejected', 'note' => $note]);
        jsonResponse(['message' => 'Payment rejected.']);
    }

    public function viewLogs(): void
    {
        $stmt = db()->query('SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 200');
        jsonResponse(['logs' => $stmt->fetchAll()]);
    }
}
