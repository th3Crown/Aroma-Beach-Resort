<?php
namespace App\Controllers\Admin;

use App\Repositories\ReservationRepository;
use Core\{Controller, Paginator, Request, Response};

final class GuestController extends Controller
{
    public function index(Request $r): Response
    {
        $q = trim((string)$r->input('q', ''));
        $repo = new ReservationRepository();
        $pager = new Paginator($repo->guestCount($q), (int)$r->input('page', 1), 10);

        return $this->view('admin/guests/index', [
            'title' => 'Guests', 'active' => 'guests',
            'guests' => $repo->guests($q, $pager->perPage, $pager->offset),
            'pager' => $pager, 'q' => $q,
        ], 'layouts/admin');
    }

    public function show(Request $r): Response
    {
        redirect('/admin/guests');
    }
}
