<?php
use App\Controllers\Admin\{DashboardController, ReservationController, ChangeRequestController, PaymentController,
    RoomController, GuestController, AccommodationController, ContentController, UserController, ReportController};
use App\Middleware\{AuthMiddleware, StaffMiddleware, AdminMiddleware, CsrfMiddleware};

$router->group(['prefix' => '/admin', 'middleware' => [AuthMiddleware::class, StaffMiddleware::class]], function ($r) {
    $r->get('', [DashboardController::class, 'index']);
    $r->get('/reservations', [ReservationController::class, 'index']);
    $r->get('/reservations/{id}', [ReservationController::class, 'show']);
    $r->post('/reservations/{id}/approve', [ReservationController::class, 'approve'], [CsrfMiddleware::class]);
    $r->post('/reservations/{id}/reject', [ReservationController::class, 'reject'], [CsrfMiddleware::class]);
    $r->post('/reservations/{id}/complete', [ReservationController::class, 'complete'], [CsrfMiddleware::class]);
    $r->get('/change-requests', [ChangeRequestController::class, 'index']);
    $r->post('/change-requests/{id}/approve', [ChangeRequestController::class, 'approve'], [CsrfMiddleware::class]);
    $r->post('/change-requests/{id}/reject', [ChangeRequestController::class, 'reject'], [CsrfMiddleware::class]);
    $r->get('/payments', [PaymentController::class, 'index']);
    $r->post('/payments/{id}/refund', [PaymentController::class, 'refund'], [CsrfMiddleware::class]);
    $r->get('/rooms', [RoomController::class, 'index']);
    $r->get('/guests', [GuestController::class, 'index']);
});

$router->group(['prefix' => '/admin', 'middleware' => [AuthMiddleware::class, AdminMiddleware::class]], function ($r) {
    $r->get('/accommodations', [AccommodationController::class, 'index']);
    $r->post('/accommodations', [AccommodationController::class, 'store'], [CsrfMiddleware::class]);
    $r->post('/accommodations/{id}', [AccommodationController::class, 'update'], [CsrfMiddleware::class]);
    $r->post('/accommodations/{id}/toggle', [AccommodationController::class, 'toggle'], [CsrfMiddleware::class]);
    $r->get('/content', [ContentController::class, 'index']);
    $r->post('/content/{kind}', [ContentController::class, 'store'], [CsrfMiddleware::class]);
    $r->post('/content/{kind}/{id}', [ContentController::class, 'update'], [CsrfMiddleware::class]);
    $r->post('/content/{kind}/{id}/delete', [ContentController::class, 'destroy'], [CsrfMiddleware::class]);
    $r->get('/users', [UserController::class, 'index']);
    $r->post('/users', [UserController::class, 'store'], [CsrfMiddleware::class]);
    $r->post('/users/{id}/role', [UserController::class, 'role'], [CsrfMiddleware::class]);
    $r->post('/users/{id}/toggle', [UserController::class, 'toggleActive'], [CsrfMiddleware::class]);
    $r->get('/reports', [ReportController::class, 'index']);
});
