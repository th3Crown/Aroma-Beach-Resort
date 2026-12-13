<?php
namespace App\Controllers\Admin;

use App\Services\DashboardService;
use Core\{Controller, Request, Response};

final class RoomController extends Controller
{
    public function index(Request $r): Response
    {
        $today = date('Y-m-d');
        $date = (string)$r->input('date', $today);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) $date = $today;

        $svc = new DashboardService();

        return $this->view('admin/rooms/index', [
            'title' => 'Rooms and cottages', 'active' => 'room',
            'date' => $date, 'units' => $svc->units($date), 'week' => $svc->week($today, 7),
        ], 'layouts/admin');
    }
}
