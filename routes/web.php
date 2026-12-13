<?php
use App\Controllers\{HomeController, AvailabilityController, ReservationController, WebhookController};
use App\Controllers\Auth\AuthController;
use App\Middleware\{AuthMiddleware, CsrfMiddleware, GuestMiddleware};

$router->get('/', [HomeController::class, 'index']);
$router->get('/availability', [AvailabilityController::class, 'index']);

$router->get('/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('/login', [AuthController::class, 'login'], [GuestMiddleware::class, CsrfMiddleware::class]);
$router->get('/register', [AuthController::class, 'showRegister'], [GuestMiddleware::class]);
$router->post('/register', [AuthController::class, 'register'], [GuestMiddleware::class, CsrfMiddleware::class]);
$router->post('/logout', [AuthController::class, 'logout'], [CsrfMiddleware::class]);
$router->get('/auth/google', [AuthController::class, 'googleRedirect']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);

$router->post('/webhooks/paymongo', [WebhookController::class, 'paymongo']);

$router->group(['middleware' => [AuthMiddleware::class]], function ($r) {
    $r->get('/my/reservations', [ReservationController::class, 'mine']);
    $r->post('/reservations', [ReservationController::class, 'store'], [CsrfMiddleware::class]);
    $r->post('/reservations/{id}/cancel', [ReservationController::class, 'cancel'], [CsrfMiddleware::class]);
    $r->post('/reservations/{id}/reschedule', [ReservationController::class, 'reschedule'], [CsrfMiddleware::class]);
});
