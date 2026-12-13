<?php
namespace App\Controllers;

use App\Models\{Accommodation, Facility, Package, Policy};
use Core\{Controller, Request, Response};

final class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $policies = Policy::all();
        usort($policies, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        return $this->view('home/index', [
            'facilities'     => Facility::all(),
            'packages'       => Package::active(),
            'policies'       => $policies,
            'accommodations' => Accommodation::active(),
        ], 'layouts/landing');
    }
}
