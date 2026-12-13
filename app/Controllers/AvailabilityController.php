<?php
namespace App\Controllers;

use App\Models\Package;
use App\Services\AvailabilityService;
use Core\{Controller, Request, Response};

final class AvailabilityController extends Controller
{
    public function index(Request $request): Response
    {
        $type = $request->input('type', 'room') === 'cottage' ? 'cottage' : 'room';
        $in = $request->input('check_in'); $out = $request->input('check_out');
        $results = ($in && $out) ? (new AvailabilityService())->search($type, $in, $out) : [];
        $packages = Package::active();
        return $this->view('home/availability', compact('results', 'type', 'in', 'out', 'packages'));
    }
}
