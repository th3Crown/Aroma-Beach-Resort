<?php
namespace App\Controllers;

use App\Models\Reservation;
use App\Repositories\ReservationRepository;
use App\Requests\ReservationRequest;
use App\Services\{PaymentService, ReservationService};
use Core\{Controller, Paginator, Request, Response};

final class ReservationController extends Controller
{
    public function __construct(private ReservationService $svc = new ReservationService()) {}

    public function mine(Request $r): Response
    {
        $repo = new ReservationRepository();
        $userId = auth_user()['id'];
        $pager = new Paginator($repo->forUserCount($userId), (int)$r->input('page', 1), 10);

        return $this->view('reservations/mine', [
            'title' => 'My reservations',
            'reservations' => $repo->forUser($userId, $pager->perPage, $pager->offset),
            'pager' => $pager,
        ]);
    }

    public function store(Request $r): Response
    {
        $v = ReservationRequest::validate($r->body);
        if (!$v->passes()) { flash('error', 'Please check your booking details.'); redirect('/availability'); }
        try {
            [$id, $code] = $this->svc->create(auth_user()['id'], $r->body);
            $reservation = Reservation::find($id);
            $checkoutUrl = (new PaymentService())->startCheckout($reservation);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/availability');
        }
        header('Location: ' . $checkoutUrl); exit;
    }

    public function cancel(Request $r): Response
    {
        $this->svc->requestChange((int)$r->params['id'], auth_user()['id'], 'cancel', $r->body);
        flash('success', 'Cancellation request sent to staff.');
        redirect('/my/reservations');
    }

    public function reschedule(Request $r): Response
    {
        $this->svc->requestChange((int)$r->params['id'], auth_user()['id'], 'reschedule', $r->body);
        flash('success', 'Reschedule request sent to staff.');
        redirect('/my/reservations');
    }
}
