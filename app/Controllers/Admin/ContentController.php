<?php
namespace App\Controllers\Admin;

use App\Models\{Facility, Package, Policy};
use Core\{Controller, Request, Response};

final class ContentController extends Controller
{
    private const BACK = '/admin/content';
    private const KINDS = [
        'facility' => [Facility::class, 'Facilities'],
        'package' => [Package::class, 'Packages'],
        'policy' => [Policy::class, 'Policies'],
    ];

    public function index(Request $r): Response
    {
        $kind = $this->kind((string)$r->input('kind', 'facility')) ?? 'facility';
        $model = self::KINDS[$kind][0];
        $rows = $model::all();
        if ($kind === 'policy') usort($rows, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        $counts = [];
        foreach (self::KINDS as $k => [$m]) $counts[$k] = count($m::all());

        return $this->view('admin/content/index', [
            'title' => 'Resort content', 'active' => 'content',
            'kind' => $kind, 'kinds' => self::KINDS, 'counts' => $counts, 'rows' => $rows,
            'edit' => (int)$r->input('edit', 0) ? $model::find((int)$r->input('edit')) : null,
        ], 'layouts/admin');
    }

    public function store(Request $r): Response
    {
        $kind = $this->kind((string)$r->params['kind']);
        if (!$kind) redirect(self::BACK);
        [$data, $error] = $this->fields($kind, $r->body);
        if ($error) { flash('error', $error); back_within(self::BACK, self::BACK); }
        self::KINDS[$kind][0]::create($data);
        flash('success', 'Added');
        back_within(self::BACK, self::BACK . '?kind=' . $kind);
    }

    public function update(Request $r): Response
    {
        $kind = $this->kind((string)$r->params['kind']);
        $id = (int)$r->params['id'];
        $model = $kind ? self::KINDS[$kind][0] : null;
        if (!$model || !$model::find($id)) redirect(self::BACK);
        [$data, $error] = $this->fields($kind, $r->body);
        if ($error) { flash('error', $error); back_within(self::BACK, self::BACK); }
        $model::update($id, $data);
        flash('success', 'Changes saved');
        back_within(self::BACK, self::BACK . '?kind=' . $kind);
    }

    public function destroy(Request $r): Response
    {
        $kind = $this->kind((string)$r->params['kind']);
        $id = (int)$r->params['id'];
        $model = $kind ? self::KINDS[$kind][0] : null;
        if (!$model || !$model::find($id)) redirect(self::BACK);
        if ($kind === 'package' && Package::inUse($id)) {
            Package::update($id, ['status' => 'inactive']);
            flash('success', 'Package is used by bookings, so it was hidden instead of deleted');
        } else {
            $model::delete($id);
            flash('success', 'Deleted');
        }
        back_within(self::BACK, self::BACK . '?kind=' . $kind);
    }

    private function kind(string $k): ?string
    {
        return isset(self::KINDS[$k]) ? $k : null;
    }

    private function fields(string $kind, array $in): array
    {
        if ($kind === 'facility') {
            $name = form_text($in, 'name', 120);
            if ($name === '') return [[], 'Enter a name'];
            return [['name' => $name, 'description' => form_text($in, 'description', 500)], null];
        }
        if ($kind === 'package') {
            $name = form_text($in, 'name', 120);
            $price = $in['price'] ?? '';
            if ($name === '') return [[], 'Enter a name'];
            if (!is_numeric($price) || (float)$price < 0 || (float)$price > 1000000) return [[], 'Enter a valid price'];
            return [[
                'name' => $name, 'description' => form_text($in, 'description', 500),
                'inclusions' => form_text($in, 'inclusions', 500), 'price' => round((float)$price, 2),
                'status' => ($in['status'] ?? '') === 'inactive' ? 'inactive' : 'active',
            ], null];
        }
        $title = form_text($in, 'title', 120);
        $body = form_text($in, 'body', 1000);
        if ($title === '' || $body === '') return [[], 'Enter a title and the policy text'];
        $order = filter_var($in['sort_order'] ?? 0, FILTER_VALIDATE_INT);
        return [['title' => $title, 'body' => $body, 'sort_order' => $order === false ? 0 : $order], null];
    }
}
