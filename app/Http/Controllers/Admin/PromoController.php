<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\PromoUsage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        return view('admin.promos.index', [
            'stats' => [
                'total' => Promo::count(),
                'active' => Promo::where('is_active', true)->count(),
                'avg' => (int) round((float) Promo::avg('percent')),
                'redeemed' => PromoUsage::count(),
            ],
        ]);
    }

    public function data()
    {
        $query = Promo::query()->withCount('usages')->orderBy('position')->orderBy('code');

        return DataTables::eloquent($query)
            ->addColumn('status', fn (Promo $p) => $p->is_active
                ? '<span class="pill delivered">Active</span>'
                : '<span class="pill pending">Inactive</span>')
            ->addColumn('used', fn (Promo $p) => $p->usages_count === 0
                ? '<span class="cell-sub">Unused</span>'
                : '<span class="count-pill">'.$p->usages_count.'</span>')
            ->addColumn('action', fn (Promo $p) => $this->actions($p))
            ->rawColumns(['status', 'used', 'action'])
            ->toJson();
    }

    public function edit(Promo $promo)
    {
        return response()->json([
            'id' => $promo->id,
            'code' => $promo->code,
            'percent' => $promo->percent,
            'min_subtotal' => $promo->min_subtotal,
            'is_active' => $promo->is_active,
            'position' => $promo->position,
        ]);
    }

    public function store(Request $request)
    {
        Promo::create($this->payload($request, null));

        return response()->json(['message' => 'Promo created.']);
    }

    public function update(Request $request, Promo $promo)
    {
        $promo->update($this->payload($request, $promo->id));

        return response()->json(['message' => 'Promo updated.']);
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();

        return response()->json(['message' => 'Promo deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = Promo::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'promo' : 'promos').' deleted.',
        ]);
    }

    protected function payload(Request $request, ?int $ignoreId): array
    {
        $data = $request->validate([
            'code' => [
                'required', 'string', 'max:40', 'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('promos', 'code')->ignore($ignoreId),
            ],
            'percent' => ['required', 'integer', 'min:1', 'max:100'],
            'min_subtotal' => ['nullable', 'integer', 'min:0'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'code' => strtoupper($data['code']),
            'percent' => (int) $data['percent'],
            'min_subtotal' => ($data['min_subtotal'] ?? null) ?: null,
            'position' => $data['position'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function actions(Promo $promo): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$promo->id.'" title="Edit promo" aria-label="Edit promo">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$promo->id.'" data-name="'.e($promo->code).'" title="Delete promo" aria-label="Delete promo">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
