<?php
namespace App\Controllers\Admin;

use App\Services\ReservationService;
use Core\{Controller, Request, Response};

final class ChangeRequestController extends Controller
{
    public function index(Request $request): Response
    {
        redirect('/admin/reservations');
    }

    public function approve(Request $r): Response
    {
        return $this->resolve($r, true);
    }

    public function reject(Request $r): Response
    {
        return $this->resolve($r, false);
    }

    private function resolve(Request $r, bool $approve): Response
    {
        try {
            (new ReservationService())->resolveChange((int)$r->params['id'], auth_user()['id'], $approve);
            flash('success', $approve ? 'Request approved' : 'Request declined');
        } catch (\DomainException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/admin/reservations');
    }
}
