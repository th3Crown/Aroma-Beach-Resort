<?php
namespace App\Controllers\Admin;

use App\Repositories\ReservationRepository;
use App\Services\{DashboardService, PaymentService};
use Core\{Controller, Paginator, Request, Response};

final class PaymentController extends Controller
{
    public function index(Request $r): Response
    {
        $repo = new ReservationRepository();
        $svc = new DashboardService();
        $counts = $repo->counts();
        $pager = new Paginator($counts['all'], (int)$r->input('page', 1), 10);

        $mode = 'Local test (gateway off)';
        if (config('payment.enabled')) {
            $mode = str_starts_with((string)config('payment.secret_key'), 'sk_live') ? 'Live' : 'Test';
        }

        return $this->view('admin/payments/index', [
            'title' => 'Payments', 'active' => 'pay',
            'rows' => $repo->adminList('all', '', $pager->perPage, $pager->offset),
            'pager' => $pager,
            'paidWeek' => $svc->paidThisWeek(),
            'awaiting' => $counts['awaiting'],
            'due' => $counts['refunds'],
            'refunded' => $counts['refunded'],
            'activity' => $svc->activity(6),
            'mode' => $mode,
        ], 'layouts/admin');
    }

    public function refund(Request $r): Response
    {
        try {
            (new PaymentService())->refund((int)$r->params['id'], auth_user()['id'], (string)$r->input('reason', 'Refund approved by staff'));
            flash('success', 'Refund returned to the guest’s GCash');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        back_to('/admin/payments');
    }
}
