<?php
namespace App\Controllers\Admin;

use App\Repositories\ReservationRepository;
use App\Services\DashboardService;
use Core\{Controller, Request, Response};

final class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $svc = new DashboardService();
        $repo = new ReservationRepository();
        $today = date('Y-m-d');

        return $this->view('admin/dashboard', [
            'title' => 'Overview',
            'active' => 'ov',
            'needs' => $repo->counts()['needs'],
            'arriving' => $svc->arrivingToday(),
            'paidWeek' => $svc->paidThisWeek(),
            'tonight' => $svc->tonight($today),
            'attention' => $repo->adminList('attention', '', 4, 0),
            'activity' => $svc->activity(3),
            'week' => $svc->week($today, 7),
        ], 'layouts/admin');
    }
}
