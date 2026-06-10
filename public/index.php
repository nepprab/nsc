<?php

require_once __DIR__ . '/../app/bootstrap.php';

use App\Http\Router;

$router = new Router();

// Authentication routes
$router->get('/', [App\Controllers\HomeController::class, 'index']);
$router->get('/login', [App\Controllers\AuthController::class, 'showLogin']);
$router->get('/register', [App\Controllers\AuthController::class, 'showRegister']);
$router->post('/register', [App\Controllers\AuthController::class, 'register'], ['middleware' => ['csrf']]);
$router->post('/login', [App\Controllers\AuthController::class, 'login'], ['middleware' => ['csrf']]);
$router->post('/logout', [App\Controllers\AuthController::class, 'logout'], ['middleware' => ['auth:user', 'csrf']]);

// Email verification routes
$router->get('/verify-email', [App\Controllers\VerificationController::class, 'showVerify']);
$router->post('/verify-email', [App\Controllers\VerificationController::class, 'verify'], ['middleware' => ['csrf']]);
$router->get('/resend-verification', [App\Controllers\VerificationController::class, 'showResendForm']);
$router->post('/resend-verification', [App\Controllers\VerificationController::class, 'resend'], ['middleware' => ['csrf']]);
$router->post('/resend-verification-authenticated', [App\Controllers\VerificationController::class, 'resendAuthenticated'], ['middleware' => ['auth:user', 'csrf']]);

// User routes
$router->get('/dashboard', [App\Controllers\UserController::class, 'dashboard'], ['middleware' => ['auth:user']]);
$router->get('/courts', [App\Controllers\UserController::class, 'listCourts'], ['middleware' => ['auth:user']]);
$router->get('/timeslots', [App\Controllers\CourtController::class, 'listTimeSlots'], ['middleware' => ['auth:user']]);
$router->post('/bookings', [App\Controllers\BookingController::class, 'createBooking'], ['middleware' => ['auth:user', 'csrf']]);
$router->get('/bookings/history', [App\Controllers\BookingController::class, 'history'], ['middleware' => ['auth:user']]);
$router->get('/teams', [App\Controllers\UserController::class, 'listTeams'], ['middleware' => ['auth:user']]);
$router->get('/rankings', [App\Controllers\UserController::class, 'rankings'], ['middleware' => ['auth:user']]);

// Admin authentication
$router->get('/admin', [App\Controllers\AdminController::class, 'showLogin']);
$router->get('/admin/login', [App\Controllers\AdminController::class, 'showLogin']);
$router->post('/admin/login', [App\Controllers\AdminController::class, 'login'], ['middleware' => ['csrf']]);
$router->post('/admin/logout', [App\Controllers\AdminController::class, 'logout'], ['middleware' => ['auth:admin', 'csrf']]);

// Admin dashboard
$router->get('/admin/dashboard', [App\Controllers\AdminController::class, 'dashboard'], ['middleware' => ['auth:admin']]);
$router->get('/admin/bookings', [App\Controllers\AdminController::class, 'listBookings'], ['middleware' => ['auth:admin', 'permission:manage_bookings']]);
$router->post('/admin/bookings/{id}/approve', [App\Controllers\AdminController::class, 'approveBooking'], ['middleware' => ['auth:admin', 'permission:manage_bookings', 'csrf']]);
$router->post('/admin/bookings/{id}/reject', [App\Controllers\AdminController::class, 'rejectBooking'], ['middleware' => ['auth:admin', 'permission:manage_bookings', 'csrf']]);

// Payments
$router->get('/admin/payments', [App\Controllers\AdminController::class, 'listPayments'], ['middleware' => ['auth:admin', 'permission:verify_payments']]);
$router->post('/admin/payments/{id}/verify', [App\Controllers\AdminController::class, 'verifyPayment'], ['middleware' => ['auth:admin', 'permission:verify_payments', 'csrf']]);
$router->post('/admin/payments/{id}/reject', [App\Controllers\AdminController::class, 'rejectPayment'], ['middleware' => ['auth:admin', 'permission:verify_payments', 'csrf']]);

// Audit logs
$router->get('/admin/logs', [App\Controllers\AdminController::class, 'viewLogs'], ['middleware' => ['auth:admin', 'permission:view_logs']]);

// Court and time slot management
$router->get('/admin/courts', [App\Controllers\CourtController::class, 'listCourts'], ['middleware' => ['auth:admin', 'permission:manage_courts']]);
$router->post('/admin/courts', [App\Controllers\CourtController::class, 'createCourt'], ['middleware' => ['auth:admin', 'permission:manage_courts', 'csrf']]);
$router->post('/admin/courts/{id}/update', [App\Controllers\CourtController::class, 'updateCourt'], ['middleware' => ['auth:admin', 'permission:manage_courts', 'csrf']]);
$router->post('/admin/courts/{id}/delete', [App\Controllers\CourtController::class, 'deleteCourt'], ['middleware' => ['auth:admin', 'permission:manage_courts', 'csrf']]);

$router->get('/admin/timeslots', [App\Controllers\CourtController::class, 'listTimeSlots'], ['middleware' => ['auth:admin', 'permission:manage_timeslots']]);
$router->post('/admin/timeslots', [App\Controllers\CourtController::class, 'createTimeSlot'], ['middleware' => ['auth:admin', 'permission:manage_timeslots', 'csrf']]);
$router->post('/admin/timeslots/{id}/update', [App\Controllers\CourtController::class, 'updateTimeSlot'], ['middleware' => ['auth:admin', 'permission:manage_timeslots', 'csrf']]);
$router->post('/admin/timeslots/{id}/delete', [App\Controllers\CourtController::class, 'deleteTimeSlot'], ['middleware' => ['auth:admin', 'permission:manage_timeslots', 'csrf']]);

// Group, season, team, and match management
$router->get('/admin/groups', [App\Controllers\TeamController::class, 'listGroups'], ['middleware' => ['auth:admin', 'permission:manage_teams']]);
$router->post('/admin/groups', [App\Controllers\TeamController::class, 'createGroup'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/groups/{id}/update', [App\Controllers\TeamController::class, 'updateGroup'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/groups/{id}/delete', [App\Controllers\TeamController::class, 'deleteGroup'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);

$router->get('/admin/seasons', [App\Controllers\TeamController::class, 'listSeasons'], ['middleware' => ['auth:admin', 'permission:manage_teams']]);
$router->post('/admin/seasons', [App\Controllers\TeamController::class, 'createSeason'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/seasons/{id}/update', [App\Controllers\TeamController::class, 'updateSeason'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/seasons/{id}/delete', [App\Controllers\TeamController::class, 'deleteSeason'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);

$router->get('/admin/teams', [App\Controllers\TeamController::class, 'listTeams'], ['middleware' => ['auth:admin', 'permission:manage_teams']]);
$router->post('/admin/teams', [App\Controllers\TeamController::class, 'createTeam'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/teams/{id}/update', [App\Controllers\TeamController::class, 'updateTeam'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);
$router->post('/admin/teams/{id}/delete', [App\Controllers\TeamController::class, 'deleteTeam'], ['middleware' => ['auth:admin', 'permission:manage_teams', 'csrf']]);

$router->get('/admin/matches', [App\Controllers\TeamController::class, 'listMatches'], ['middleware' => ['auth:admin', 'permission:manage_matches']]);
$router->post('/admin/matches', [App\Controllers\TeamController::class, 'createMatch'], ['middleware' => ['auth:admin', 'permission:manage_matches', 'csrf']]);
$router->post('/admin/matches/{id}/update', [App\Controllers\TeamController::class, 'updateMatch'], ['middleware' => ['auth:admin', 'permission:manage_matches', 'csrf']]);
$router->post('/admin/matches/{id}/delete', [App\Controllers\TeamController::class, 'deleteMatch'], ['middleware' => ['auth:admin', 'permission:manage_matches', 'csrf']]);
$router->post('/admin/matches/{id}/result', [App\Controllers\TeamController::class, 'updateMatchResult'], ['middleware' => ['auth:admin', 'permission:manage_matches', 'csrf']]);

$router->get('/admin/rankings', [App\Controllers\TeamController::class, 'rankings'], ['middleware' => ['auth:admin', 'permission:manage_matches']]);

// Admin account management
$router->get('/admin/admins', [App\Controllers\AdminManagementController::class, 'listAdmins'], ['middleware' => ['auth:admin', 'permission:manage_admins']]);
$router->post('/admin/admins', [App\Controllers\AdminManagementController::class, 'createAdmin'], ['middleware' => ['auth:admin', 'permission:manage_admins', 'csrf']]);
$router->post('/admin/admins/{id}/update', [App\Controllers\AdminManagementController::class, 'updateAdmin'], ['middleware' => ['auth:admin', 'permission:manage_admins', 'csrf']]);
$router->post('/admin/admins/{id}/delete', [App\Controllers\AdminManagementController::class, 'deleteAdmin'], ['middleware' => ['auth:admin', 'permission:manage_admins', 'csrf']]);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
