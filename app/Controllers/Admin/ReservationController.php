<?php
namespace App\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Repositories\ReservationRepository;
use App\Services\ReservationService;
use Core\{Controller, Paginator, Request, Response};

final class ReservationController extends Controller
{
    public function index(Request $r): Response
    {
        $filter = (string)$r->input('filter', 'all');
        if (!in_array($filter, ['all', 'needs', 'awaiting', 'refunds'], true)) $filter = 'all';
        $q = trim((string)$r->input('q', ''));

        $repo = new ReservationRepository();
        $pager = new Paginator($repo->adminCount($filter, $q), (int)$r->input('page', 1), 10);

        return $this->view('admin/reservations/index', [
            'title' => 'Reservations', 'active' => 'req',
            'rows' => $repo->adminList($filter, $q, $pager->perPage, $pager->offset),
            'pager' => $pager, 'counts' => $repo->counts(), 'filter' => $filter, 'q' => $q,
            'changes' => $repo->pendingChanges(),
        ], 'layouts/admin');
    }

    public function show(Request $r): Response
    {
        redirect('/admin/reservations');
    }

    public function approve(Request $r): Response
    {
        (new ReservationService())->setStatus((int)$r->params['id'], ReservationStatus::Confirmed);
        flash('success', 'Reservation approved');
        back_to('/admin/reservations');
    }

    public function reject(Request $r): Response
    {
        (new ReservationService())->setStatus((int)$r->params['id'], ReservationStatus::Rejected);
        flash('success', 'Reservation rejected. Send the refund when ready.');
        back_to('/admin/reservations');
    }

    public function complete(Request $r): Response
    {
        (new ReservationService())->setStatus((int)$r->params['id'], ReservationStatus::Completed);
        flash('success', 'Reservation marked completed');
        back_to('/admin/reservations');
    }
}
