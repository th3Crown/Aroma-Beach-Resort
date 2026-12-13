<?php
namespace App\Controllers\Admin;

use App\Models\Accommodation;
use App\Repositories\AccommodationRepository;
use Core\{Controller, Paginator, Request, Response};

final class AccommodationController extends Controller
{
    private const BACK = '/admin/accommodations';

    public function index(Request $r): Response
    {
        $type = (string)$r->input('type', 'all');
        $q = trim((string)$r->input('q', ''));
        $repo = new AccommodationRepository();
        $pager = new Paginator($repo->count($type, $q), (int)$r->input('page', 1), 10);
        $edit = (int)$r->input('edit', 0) ? Accommodation::find((int)$r->input('edit')) : null;

        return $this->view('admin/accommodations/index', [
            'title' => 'Accommodations', 'active' => 'acc',
            'rows' => $repo->list($type, $q, $pager->perPage, $pager->offset),
            'pager' => $pager, 'type' => $type, 'q' => $q, 'edit' => $edit,
            'summary' => $repo->summary(),
        ], 'layouts/admin');
    }

    public function store(Request $r): Response
    {
        [$data, $error] = $this->fields($r->body, true);
        if ($error) { flash('error', $error); back_within(self::BACK, self::BACK); }
        Accommodation::create($data + ['status' => 'active']);
        flash('success', $data['name'] . ' added');
        back_within(self::BACK, self::BACK);
    }

    public function update(Request $r): Response
    {
        $id = (int)$r->params['id'];
        if (!Accommodation::find($id)) { flash('error', 'Accommodation not found'); redirect(self::BACK); }
        [$data, $error] = $this->fields($r->body, false);
        if ($error) { flash('error', $error); back_within(self::BACK, self::BACK); }
        Accommodation::update($id, $data);
        flash('success', 'Changes saved');
        back_within(self::BACK, self::BACK);
    }

    public function toggle(Request $r): Response
    {
        $a = Accommodation::find((int)$r->params['id']);
        if (!$a) { flash('error', 'Accommodation not found'); redirect(self::BACK); }
        $next = $a['status'] === 'active' ? 'inactive' : 'active';
        Accommodation::update((int)$a['id'], ['status' => $next]);
        flash('success', $a['name'] . ($next === 'active' ? ' is bookable again' : ' hidden from new bookings. Existing bookings are kept'));
        back_within(self::BACK, self::BACK);
    }

    private function fields(array $in, bool $withType): array
    {
        $name = form_text($in, 'name', 100);
        $capacity = $in['capacity'] ?? '';
        $rate = $in['rate'] ?? '';
        if ($name === '') return [[], 'Enter a name'];
        if (filter_var($capacity, FILTER_VALIDATE_INT) === false || (int)$capacity < 1 || (int)$capacity > 200) return [[], 'Guests must be a whole number from 1 to 200'];
        if (!is_numeric($rate) || (float)$rate <= 0 || (float)$rate > 1000000) return [[], 'Enter a rate above zero'];
        $data = ['name' => $name, 'description' => form_text($in, 'description', 500), 'capacity' => (int)$capacity, 'rate' => round((float)$rate, 2)];
        if ($withType) {
            $type = $in['type'] ?? '';
            if (!in_array($type, ['room', 'cottage'], true)) return [[], 'Choose room or cottage'];
            $data['type'] = $type;
        }
        return [$data, null];
    }
}
